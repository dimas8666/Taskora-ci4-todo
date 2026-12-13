<?php

namespace App\Controllers;

use App\Models\NoteModel;
use App\Models\TodoModel;

class Todo extends BaseController
{
    public function dashboard()
    {
        $userId = (int) session()->get('user_id');
        $allTodos = (new TodoModel())
            ->where('user_id', $userId)
            ->orderBy('id', 'DESC')
            ->findAll();

        $search = $this->request->getGet('search');
        $search = \is_string($search) ? mb_substr(trim($search), 0, 100) : '';
        $todos  = $search === ''
            ? $allTodos
            : array_values(array_filter(
                $allTodos,
                static fn (array $todo): bool => mb_stripos($todo['task'], $search) !== false,
            ));

        $completed = \count(array_filter($allTodos, static fn (array $todo): bool => $todo['status'] === 'Completed'));
        $pending   = \count(array_filter($allTodos, static fn (array $todo): bool => $todo['status'] === 'Pending'));
        $total     = \count($allTodos);
        $percentage = $total > 0 ? (int) round(($completed / $total) * 100) : 0;

        $weeklyActivity = [
            'Sen' => 0,
            'Sel' => 0,
            'Rab' => 0,
            'Kam' => 0,
            'Jum' => 0,
            'Sab' => 0,
            'Min' => 0,
        ];
        $dayMap = [
            'Mon' => 'Sen',
            'Tue' => 'Sel',
            'Wed' => 'Rab',
            'Thu' => 'Kam',
            'Fri' => 'Jum',
            'Sat' => 'Sab',
            'Sun' => 'Min',
        ];
        $weekStart = strtotime('monday this week');

        foreach ($allTodos as $todo) {
            $completedAt = strtotime($todo['completed_at'] ?? $todo['created_at'] ?? '');

            if ($todo['status'] === 'Completed' && $completedAt !== false && $completedAt >= $weekStart) {
                $day = $dayMap[date('D', $completedAt)];
                $weeklyActivity[$day] += 1;
            }
        }

        $maxTasksPerDay = max(1, max($weeklyActivity));
        foreach ($weeklyActivity as $day => $count) {
            $weeklyActivity[$day] = $count === 0 ? 0 : min(100, max(15, ($count / $maxTasksPerDay) * 100));
        }

        $monthParameter = $this->request->getGet('month');
        $calendarMonth  = new \DateTimeImmutable('first day of this month');

        if (\is_string($monthParameter) && preg_match('/\A\d{4}-(0[1-9]|1[0-2])\z/', $monthParameter)) {
            $requestedMonth = \DateTimeImmutable::createFromFormat('!Y-m', $monthParameter);
            if ($requestedMonth !== false) {
                $calendarMonth = $requestedMonth;
            }
        }

        $daysInMonth     = (int) $calendarMonth->format('t');
        $firstDayOfMonth = (int) $calendarMonth->format('N');
        $tasksByDate     = [];

        foreach ($allTodos as $todo) {
            $taskDate = $todo['due_date'] ?: $todo['created_at'];
            if (! empty($taskDate)) {
                $dateKey = date('Y-m-d', strtotime($taskDate));
                $tasksByDate[$dateKey][] = $todo;
            }
        }

        $calendarDays = array_fill(0, $firstDayOfMonth - 1, null);
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $date = $calendarMonth->format('Y-m-') . str_pad((string) $day, 2, '0', STR_PAD_LEFT);
            $calendarDays[] = [
                'day'     => $day,
                'date'    => $date,
                'tasks'   => $tasksByDate[$date] ?? [],
                'isToday' => $date === date('Y-m-d'),
            ];
        }

        return view('dashboard', [
            'username'       => session()->get('username'),
            'todos'          => $todos,
            'search'         => $search,
            'total'          => $total,
            'pending'        => $pending,
            'completed'      => $completed,
            'percentage'     => $percentage,
            'tasksByDate'    => $tasksByDate,
            'calendarDays'   => $calendarDays,
            'calendarMonth'  => $calendarMonth->format('Y-m'),
            'previousMonth'  => $calendarMonth->modify('-1 month')->format('Y-m'),
            'nextMonth'      => $calendarMonth->modify('+1 month')->format('Y-m'),
            'monthLabel'     => (new \IntlDateFormatter('id_ID', \IntlDateFormatter::NONE, \IntlDateFormatter::NONE, null, null, 'MMMM yyyy'))->format($calendarMonth),
            'todayDay'       => $dayMap[date('D')],
            'notes'          => (new NoteModel())->where('user_id', $userId)->orderBy('id', 'DESC')->findAll(),
            'weeklyActivity' => $weeklyActivity,
        ]);
    }

    public function add()
    {
        $taskData = $this->taskDataFromRequest();
        if ($taskData === null) {
            return $this->dashboardError('Nama tugas, prioritas, atau tenggat tidak valid.');
        }

        $model = new TodoModel();
        if ($model->insert([
            'user_id'     => (int) session()->get('user_id'),
            'task'        => $taskData['task'],
            'priority'    => $taskData['priority'],
            'status'      => 'Pending',
            'due_date'    => $taskData['due_date'],
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s'),
            'completed_at' => null,
        ]) === false) {
            return $this->dashboardError('Tugas tidak dapat disimpan. Silakan coba kembali.');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Tugas berhasil ditambahkan.');
    }

    public function update($id)
    {
        $model = new TodoModel();
        $todo  = $model->where('id', (int) $id)
            ->where('user_id', (int) session()->get('user_id'))
            ->first();

        if ($todo === null) {
            return $this->dashboardError('Tugas tidak ditemukan.');
        }

        $taskData = $this->taskDataFromRequest();
        if ($taskData === null) {
            return $this->dashboardError('Nama tugas, prioritas, atau tenggat tidak valid.');
        }

        if (! $model->update($todo['id'], $taskData + ['updated_at' => date('Y-m-d H:i:s')])) {
            return $this->dashboardError('Tugas tidak dapat diperbarui.');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Tugas berhasil diperbarui.');
    }

    public function toggle($id)
    {
        $userId = (int) session()->get('user_id');
        $model  = new TodoModel();
        $todo   = $model->where('id', (int) $id)->where('user_id', $userId)->first();

        if ($todo === null) {
            return $this->dashboardError('Tugas tidak ditemukan.');
        }

        $status = $todo['status'] === 'Completed' ? 'Pending' : 'Completed';

        if (! $model->update($todo['id'], [
            'status'       => $status,
            'updated_at'   => date('Y-m-d H:i:s'),
            'completed_at' => $status === 'Completed' ? date('Y-m-d H:i:s') : null,
        ])) {
            return $this->dashboardError('Status tugas tidak dapat diperbarui.');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Status tugas berhasil diperbarui.');
    }

    public function delete($id)
    {
        $deleted = (new TodoModel())
            ->where('id', (int) $id)
            ->where('user_id', (int) session()->get('user_id'))
            ->delete();

        if (! $deleted) {
            return $this->dashboardError('Tugas tidak ditemukan atau tidak dapat dihapus.');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Tugas berhasil dihapus.');
    }

    public function addNote()
    {
        $content = $this->request->getPost('content');

        if (! \is_string($content)) {
            return $this->dashboardError('Isi catatan tidak valid.');
        }

        $content = trim($content);
        if ($content === '' || mb_strlen($content) > 5000) {
            return $this->dashboardError('Catatan wajib diisi dan maksimal 5.000 karakter.');
        }

        if ((new NoteModel())->insert([
            'user_id' => (int) session()->get('user_id'),
            'content' => $content,
        ]) === false) {
            return $this->dashboardError('Catatan tidak dapat disimpan. Silakan coba kembali.');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Catatan berhasil ditambahkan.');
    }

    public function deleteNote($id)
    {
        $deleted = (new NoteModel())
            ->where('id', (int) $id)
            ->where('user_id', (int) session()->get('user_id'))
            ->delete();

        if (! $deleted) {
            return $this->dashboardError('Catatan tidak ditemukan atau tidak dapat dihapus.');
        }

        return redirect()->to(base_url('dashboard'))->with('success', 'Catatan berhasil dihapus.');
    }

    private function dashboardError(string $message)
    {
        return redirect()->to(base_url('dashboard'))->with('error', $message);
    }

    private function taskDataFromRequest(): ?array
    {
        $task     = $this->request->getPost('task');
        $priority = $this->request->getPost('priority');
        $dueDate  = $this->request->getPost('due_date') ?? '';

        if (! \is_string($task) || ! \is_string($priority) || ! \is_string($dueDate)) {
            return null;
        }

        $task     = trim($task);
        $priority = trim($priority);
        $dueDate  = trim($dueDate);

        if ($task === '' || mb_strlen($task) > 255 || ! \in_array($priority, ['Low', 'Medium', 'High'], true)) {
            return null;
        }

        if ($dueDate !== '') {
            $parsedDate = \DateTimeImmutable::createFromFormat('!Y-m-d', $dueDate);
            $errors     = \DateTimeImmutable::getLastErrors();

            if (
                $parsedDate === false
                || $parsedDate->format('Y-m-d') !== $dueDate
                || $dueDate < '1000-01-01'
                || $dueDate > '9999-12-31'
                || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
            ) {
                return null;
            }
        }

        return [
            'task'     => $task,
            'priority' => $priority,
            'due_date' => $dueDate === '' ? null : $dueDate,
        ];
    }
}
