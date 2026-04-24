<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\Company;
use App\Models\User;
use App\Models\Task;

class Controller
{
    use AuthorizesRequests, ValidatesRequests;

    public function welcome()
    {
        return view('welcome');
    }

    public function showAllCompanies()
    {
        $companies = Company::all();
        $users=User::all();
        return view('all-companies', compact('companies'));
    }

    public function showCreateCompany()
    {
        return view('create-company-form');
    }

    public function registerCompany(Request $request)
    {
        $request->validate([
            'user_name' => 'required|string',
            'user_email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'company_name' => 'required|string|max:255',
            'company_email' => 'nullable|email|unique:companies,email',
            'address' => 'nullable|string|max:500',
        ]);

        DB::beginTransaction();

        try {
            $company = Company::create([
                'name' => $request->company_name,
                'email' => $request->company_email,
                'address' => $request->address,
            ]);

            $user = User::create([
                'name' => $request->user_name,
                'email' => $request->user_email,
                'password' => Hash::make($request->password),
                'company_id' => $company->id,
                'role' => 'admin',
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Company + Admin created successfully',
                'company' => $company,
                'user' => $user,
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'message' => 'Something went wrong',
                'error' => $e->getMessage(),
            ], 500);
        }

        return redirect('/post-login?user_id=' . $user->id);
    }

    public function showLogin(Request $request)
    {
        return view('loginpage');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'message' => 'Invalid email or password'
            ], 401);
        }

        Cookie::queue('user_id', $user->id, 60);
        Cookie::queue('company_id', $user->company_id, 60);
        Cookie::queue('role', $user->role, 60);

        return redirect('/post-login');
    }

    public function postLogin(Request $request)
    {
        $userId = $request->cookie('user_id');
        $user = User::where('id', $userId)->first();
        $company = Company::where('id', $user->company_id)->first();

        if ($user->role == 'admin') {
            return view('admin-dashboard', compact('user', 'company'));
        } else if ($user->role == 'member') {
            $tasks = Task::where('user_id', $user->id)->get();

            return view('member-dashboard', compact('user', 'company', 'tasks'));
        }
    }

    public function showCreateEmployee()
    {
        return view('create-employee');
    }

    public function createEmployee(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
        ]);

        $user_id = $request->cookie('user_id');
        $company_id = $request->cookie('company_id');
        $role = $request->cookie('role');

        if (!$user_id || !$company_id) {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        if ($role != 'admin') {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'company_id' => $company_id,
            'role' => 'member',
        ]);

        return response()->json([
            'message' => 'Employee Created',
            'user' => $user,
        ], 401);
    }

    public function companyUsers(Request $request)
    {
        $company_id = $request->cookie('company_id');
        $users = User::where('company_id', $company_id)->get();
        $company = Company::where('id', $company_id)->first();

        return view('all_users', compact('users', 'company'));
    }

    public function showCreateTask(Request $request)
    {
        $user_id = $request->cookie('user_id');
        $company_id = $request->cookie('company_id');
        $role = $request->cookie('role');

        if (!$user_id || !$company_id) {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        if ($role != 'admin') {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        $company = Company::where('id', $company_id)->first();
        $users = User::where('company_id', $company_id)->get();

        return view('create_task', compact('users', 'company'));
    }

    public function createTask(Request $request)
    {
        $user_id = $request->cookie('user_id');
        $company_id = $request->cookie('company_id');
        $role = $request->cookie('role');

        if (!$user_id || !$company_id) {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        if ($role != 'admin') {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        $request->validate([
            'title' => 'required|string',
        ]);

        $task = Task::create([
            'title' => $request->title,
            'description' => $request->description,
            'company_id' => $company_id,
            'user_id' => $request->assigned_to,
            'due_date' => $request->due_date,
        ]);

        return response()->json([
            'message' => 'Task Created',
            'task' => $task,
        ], 401);
    }

    public function allTasks(Request $request)
    {
        $user_id = $request->cookie('user_id');
        $company_id = $request->cookie('company_id');

        if (!$user_id || !$company_id) {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        $tasks = Task::where('company_id', $company_id)->get();
        $company = Company::find($company_id);

        return view('tasks', compact('tasks', 'company'));
    }

    public function viewTaskDetail(Request $request, $id)
    {
        $user_id = $request->cookie('user_id');
        $company_id = $request->cookie('company_id');

        if (!$user_id || !$company_id) {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        $company = Company::find($company_id);
        $task = Task::find($id);
        $user = User::where('id', $task->user_id)->first();

        return view('view-task-detail', compact('task', 'user', 'company'));
    }

    public function assignedTasks(Request $request)
    {
        $user_id = $request->cookie('user_id');
        $company_id = $request->cookie('company_id');

        if (!$user_id || !$company_id) {
            return response()->json([
                'message' => 'Unathorized access',
            ], 401);
        }

        $tasks = Task::where('user_id', $user_id)->get();
        $company = Company::find($company_id);

        return view('tasks', compact('tasks', 'company'));
    }

    public function updateTaskStatus(Request $request)
    {
        $task = Task::findOrFail($request->task_id);
        $task->status = $request->status;
        $task->save();

        return redirect()->back();
    }

    public function logout()
    {
        Cookie::queue(Cookie::forget('user_id'));
        Cookie::queue(Cookie::forget('company_id'));
        Cookie::queue(Cookie::forget('role'));

        return redirect('/');
    }
}