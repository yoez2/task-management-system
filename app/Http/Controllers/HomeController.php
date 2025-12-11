<?php
namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        return view('home');
    }

    public function upload(Request $request)
    {
        $task = new Task;
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = $request->status;
        $task->save();

        return redirect('/view')->with('success', 'Task data uploaded successfully!');
    }

    public function view()
    {
        $data = Task::all();
        return view('display', compact('data'));
    }


      public function delete($id)
    {
        $task = Task::find($id);
        $task->delete(); 
        return back()->with('success', 'task data deleted successfully!');
    }



      public function search(Request $request)
    {
        $search = $request -> search;
        $data = Task::where('title','like','%'.$search.'%') -> get();
        return view('display',compact('data')); 

    }



            public function edit($id)
        {
            $task = Task::find($id);
            return view('update', compact('task'));
        }


    

        public function update(Request $request, $id)
    {
        $task = Task::find($id);
        $task->title = $request->title;
        $task->description = $request->description;
        $task->status = $request->status;
        $task->save();

        return redirect('/view')->with('success', 'task data updated successfully!');
    }





}
