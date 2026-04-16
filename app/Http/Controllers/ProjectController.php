<?php
 
namespace App\Http\Controllers;
 
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Models\Project;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\RedirectResponse;
 
class ProjectController extends Controller
{
   public function __construct(
        protected UserService $userService
    ) {
    }

    public function index()
    {
        $projects = $this->userService->all();
        return view('projects.index',compact('projects'));
    }
 
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('projects.create');
    }
 
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
        ]);

        $project = $this->userService->create($data);
    
        return redirect()->route('projects.index')
                        ->with('success','Project saved successfully!');
    }
 
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $project = $this->userService->find($id);
    
        return view('projects.show', ['project' => $project]);
    }
 
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $project = Project::find($id);
    
        return view('projects.edit', ['project' => $project]);
    }
 
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $data = $request->validate([
            'name' => 'required|max:255',
            'description' => 'required',
        ]);
    
        $project = $this->userService->update($data, $id);
    
        return redirect()->route('projects.index')
                        ->with('success','Project updated successfully!');
    }
 
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id) 
    {
        $result = $this->userService->delete($id);
        
        return redirect()->route('projects.index')
                         ->with('success','Project deleted successfully!');
    }
}