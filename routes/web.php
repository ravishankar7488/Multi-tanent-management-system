<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Post;

Route::get('/', [Controller::class, 'welcome']);

Route::get('/all-companies', [Controller::class,'showAllCompanies']);

Route::get('/create-company', [Controller::class, 'showCreateCompany']);
Route::post('/register-company', [Controller::class, 'registerCompany']);

Route::get('/login', [Controller::class, 'showLogin']);
Route::post('/login', [Controller::class, 'login']);

Route::get('/post-login', [Controller::class, 'postLogin']);

Route::get('/create-employee', [Controller::class, 'showCreateEmployee']);
Route::post('/create-employee', [Controller::class, 'createEmployee']);

Route::get('/company-users', [Controller::class, 'companyUsers']);

Route::get('/create-task', [Controller::class, 'showCreateTask']);
Route::post('/create-task', [Controller::class, 'createTask']);

Route::get('/tasks', [Controller::class, 'allTasks']);
Route::get('/view-task-detail/{id}', [Controller::class, 'viewTaskDetail']);

Route::get('/assigned-tasks', [Controller::class, 'assignedTasks']);

Route::post('/update-task-status', [Controller::class, 'updateTaskStatus']);

Route::get('/logout', [Controller::class, 'logout']);



//Some testing routes
Route::get("/banner", function () {return view("bannertest");});

route::get('/create-post', function () {return view('createPost');});
route::post('/create-post', function (Request $request) {
    $post = Post::create([
            'content' => $request->postdata,
        ]);
    return "Success";
});
route::get('/posts', function () {
    $posts=Post::All();    
return view('posts', compact("posts"));});

Route::post('/like-post/{id}', function($id) {
    $post = App\Models\Post::findOrFail($id);
    if($post->likes>0){$post->likes = 0;}
    else{$post->likes += 1;}
    $post->save();

    return response()->json([
        'likes' => $post->likes
    ]);
});

Route::get('/dashboard', function () {
    return view('test');
});