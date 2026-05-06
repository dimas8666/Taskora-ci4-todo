<?php

namespace App\Controllers;

use App\Models\TodoModel;
use App\Models\NoteModel;

class Todo extends BaseController
{
    public function dashboard()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $todoModel = new TodoModel();
        
        $search = $this->request->getGet('search');
        if ($search) {
            $todos = $todoModel->where('user_id', $userId)->like('task', $search)->orderBy('id', 'DESC')->findAll();
        } else {
            $todos = $todoModel->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
        }

        $data = [
            'username' => session()->get('username'),
            'todos' => $todos,
            'total' => count($todos),
            'pending' => count(array_filter($todos, fn($todo) => $todo['status'] === 'Pending')),
            'completed' => count(array_filter($todos, fn($todo) => $todo['status'] === 'Completed')),
        ];
        
        $data['percentage'] = $data['total'] > 0 ? round(($data['completed'] / $data['total']) * 100) : 0;

        $noteModel = new NoteModel();
        $notes = $noteModel->where('user_id', $userId)->orderBy('id', 'DESC')->findAll();
        
        // Real weekly activity (Senin - Minggu)
        $weeklyActivity = [
            'Sen' => 0, 'Sel' => 0, 'Rab' => 0, 'Kam' => 0, 'Jum' => 0, 'Sab' => 0, 'Min' => 0
        ];
        
        $dayMap = [
            'Mon' => 'Sen', 'Tue' => 'Sel', 'Wed' => 'Rab', 
            'Thu' => 'Kam', 'Fri' => 'Jum', 'Sat' => 'Sab', 'Sun' => 'Min'
        ];

        $maxTasksPerDay = 5;

        foreach ($todos as $todo) {
            if ($todo['status'] === 'Completed') {
                $created = strtotime($todo['created_at']);
                if ($created >= strtotime('-7 days')) {
                    $dayNameEn = date('D', $created);
                    $dayNameId = $dayMap[$dayNameEn];
                    $weeklyActivity[$dayNameId] += 1;
                }
            }
        }

        foreach ($weeklyActivity as $day => $count) {
            if ($count == 0) {
                $weeklyActivity[$day] = 5; 
            } else {
                $weeklyActivity[$day] = min(100, max(15, ($count / $maxTasksPerDay) * 100));
            }
        }

        // Generate Calendar Data for current month
        $currentMonth = date('m');
        $currentYear = date('Y');
        $daysInMonth = date('t', strtotime("$currentYear-$currentMonth-01"));
        $firstDayOfMonth = date('N', strtotime("$currentYear-$currentMonth-01"));
        
        $calendarDays = [];
        $tasksByDate = [];
        foreach ($todos as $t) {
            $dateKey = date('Y-m-d', strtotime($t['created_at']));
            if (!isset($tasksByDate[$dateKey])) {
                $tasksByDate[$dateKey] = [];
            }
            $tasksByDate[$dateKey][] = $t;
        }

        $blanks = $firstDayOfMonth - 1;
        for ($i = 0; $i < $blanks; $i++) {
            $calendarDays[] = null;
        }
        
        for ($day = 1; $day <= $daysInMonth; $day++) {
            $dateStr = sprintf("%04d-%02d-%02d", $currentYear, $currentMonth, $day);
            $calendarDays[] = [
                'day' => $day,
                'date' => $dateStr,
                'tasks' => $tasksByDate[$dateStr] ?? [],
                'isToday' => $dateStr === date('Y-m-d')
            ];
        }

        $data['tasksByDate'] = $tasksByDate;
        $data['calendarDays'] = $calendarDays;
        $data['notes'] = $notes;
        $data['weeklyActivity'] = $weeklyActivity;

        return view('dashboard', $data);
    }

    public function add()
    {
        $todoModel = new TodoModel();
        $todoModel->insert([
            'user_id' => session()->get('user_id'),
            'task' => $this->request->getPost('task'),
            'priority' => $this->request->getPost('priority') ?? 'Medium',
            'status' => 'Pending'
        ]);
        return redirect()->to('/dashboard');
    }

    public function complete($id)
    {
        $todoModel = new TodoModel();
        $todoModel->update($id, ['status' => 'Completed']);
        return redirect()->to('/dashboard');
    }

    public function delete($id)
    {
        $todoModel = new TodoModel();
        $todoModel->where('id', $id)->where('user_id', session()->get('user_id'))->delete();
        return redirect()->to('/dashboard');
    }

    public function addNote()
    {
        $noteModel = new NoteModel();
        $noteModel->insert([
            'user_id' => session()->get('user_id'),
            'content' => $this->request->getPost('content')
        ]);
        return redirect()->to('/dashboard');
    }

    public function deleteNote($id)
    {
        $noteModel = new NoteModel();
        $noteModel->where('id', $id)->where('user_id', session()->get('user_id'))->delete();
        return redirect()->to('/dashboard');
    }
}