<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\News;

class NewsController extends Controller
{
    public function index(){
        $query = News::with('creator')->where('institution_id', app('current_institution'));
        
        $user = auth()->user();
        
        // Department admins can only see news for their department or general news
        if ($user && $user->role === 'department_admin') {
            $query->where(function($q) use ($user) {
                $q->where('scope', 'department')
                  ->where('scope_id', $user->department_id)
                  ->orWhere('scope', 'all')
                  ->orWhere('scope', null)
                  ->orWhere('created_by', $user->id); // Can see news they created
            });
        }
        
        $news = $query->orderByDesc('published_at')->paginate(10);
        
        // Get stats
        $institutionId = app('current_institution');
        $totalArticles = News::where('institution_id', $institutionId)->count();
        $thisMonth = News::where('institution_id', $institutionId)
            ->whereMonth('published_at', now()->month)
            ->whereYear('published_at', now()->year)
            ->count();
        
        // Get most popular category
        $popularCategory = News::where('institution_id', $institutionId)
            ->selectRaw('category, COUNT(*) as count')
            ->groupBy('category')
            ->orderByDesc('count')
            ->first();
        
        $stats = [
            'total' => $totalArticles,
            'this_month' => $thisMonth,
            'popular_category' => $popularCategory ? ucwords(str_replace('-', ' ', $popularCategory->category)) : 'None'
        ];
        
        return view('news.index', compact('news', 'stats'));
    }
    public function create(){ return view('news.create'); }
    public function store(Request $r){
        $r->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|in:institutional,alumni-success,events,achievements,announcements',
            'scope' => 'nullable|string|in:global,department,chapter',
        ]);
        
        $user = auth()->user();
        $scope = $r->scope ?? 'global';
        $scopeId = $r->scope_id;
        
        // Department admins can only create news for their department
        if ($user->role === 'department_admin') {
            $scope = 'department';
            $scopeId = $user->department_id;
            
            // Validate that department admin is not trying to create news for other departments
            if ($r->scope === 'department' && $r->scope_id != $user->department_id) {
                abort(403, 'You can only create news for your own department.');
            }
        }
        
        $n = new News();
        $n->title = $r->title;
        $n->content = $r->content;
        $n->category = $r->category ?? 'institutional';
        $n->scope = $scope;
        $n->scope_id = $scopeId;
        $n->institution_id = app('current_institution');
        $n->created_by = auth()->id();
        $n->published_at = now();
        $n->save();
        
        return redirect()->route('news.index')->with('success', 'News article published successfully!');
    }

    /**
     * Display the specified news article
     */
    public function show(News $news)
    {
        // Check if news belongs to current institution
        if ($news->institution_id !== app('current_institution')) {
            abort(404);
        }
        
        // Load creator relationship
        $news->load('creator');
        
        return view('news.show', compact('news'));
    }

    /**
     * Show the form for editing the specified news article
     */
    public function edit(News $news)
    {
        // Check if news belongs to current institution
        if ($news->institution_id !== app('current_institution')) {
            abort(404);
        }
        
        $user = auth()->user();
        
        // Only allow editing by admins or the creator
        if (!in_array($user->role, ['super_admin', 'department_admin', 'chapter_admin']) && $news->created_by !== $user->id) {
            abort(403, 'You are not authorized to edit this news article.');
        }
        
        // Department admins can only edit news for their department
        if ($user->role === 'department_admin') {
            if ($news->scope === 'department' && $news->scope_id !== $user->department_id) {
                abort(403, 'You can only edit news for your own department.');
            }
        }
        
        // Load creator relationship
        $news->load('creator');
        
        return view('news.edit', compact('news'));
    }

    /**
     * Update the specified news article
     */
    public function update(Request $request, News $news)
    {
        // Check if news belongs to current institution
        if ($news->institution_id !== app('current_institution')) {
            abort(404);
        }
        
        $user = auth()->user();
        
        // Only allow editing by admins or the creator
        if (!in_array($user->role, ['super_admin', 'department_admin', 'chapter_admin']) && $news->created_by !== $user->id) {
            abort(403, 'You are not authorized to edit this news article.');
        }
        
        // Department admins can only edit news for their department
        if ($user->role === 'department_admin') {
            if ($news->scope === 'department' && $news->scope_id !== $user->department_id) {
                abort(403, 'You can only edit news for your own department.');
            }
        }
        
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'category' => 'nullable|string|in:institutional,alumni-success,events,achievements,announcements',
            'scope' => 'nullable|string|in:global,department,chapter',
        ]);
        
        $scope = $request->scope ?? $news->scope;
        $scopeId = $request->scope_id ?? $news->scope_id;
        
        // Department admins can only update news for their department
        if ($user->role === 'department_admin') {
            $scope = 'department';
            $scopeId = $user->department_id;
            
            // Validate that department admin is not trying to change to other departments
            if ($request->scope === 'department' && $request->scope_id != $user->department_id) {
                abort(403, 'You can only update news for your own department.');
            }
        }
        
        $news->update([
            'title' => $request->title,
            'content' => $request->content,
            'category' => $request->category ?? $news->category,
            'scope' => $scope,
            'scope_id' => $scopeId
        ]);
        
        return redirect()->route('news.index')->with('success', 'News article updated successfully');
    }

    /**
     * Remove the specified news article
     */
    public function destroy(News $news)
    {
        // Check if news belongs to current institution
        if ($news->institution_id !== app('current_institution')) {
            abort(404);
        }
        
        $user = auth()->user();
        
        // Only allow deletion by admins or the creator
        if (!$user->isAdmin() && $news->created_by !== $user->id) {
            abort(403, 'You are not authorized to delete this news article.');
        }
        
        // Department admins can only delete news for their department
        if ($user->role === 'department_admin') {
            if ($news->scope === 'department' && $news->scope_id !== $user->department_id) {
                abort(403, 'You can only delete news for your own department.');
            }
        }
        
        $news->delete();
        
        return redirect()->route('news.index')->with('success', 'News article deleted successfully');
    }
}
