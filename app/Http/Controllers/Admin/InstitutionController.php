<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Institution;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class InstitutionController extends Controller
{
    /**
     * Display a listing of institutions
     */
    public function index()
    {
        $institutions = Institution::orderBy('created_at', 'desc')->paginate(10);
        return view('admin.super.institutions.index', compact('institutions'));
    }

    /**
     * Show the form for creating a new institution
     */
    public function create()
    {
        return view('admin.super.institutions.create');
    }

    /**
     * Store a newly created institution
     */
    public function store(Request $request)
    {
        $this->validator($request->all())->validate();

        // Check if subdomain already exists
        $existingSubdomain = Institution::where('subdomain', $request->subdomain)->first();
        if ($existingSubdomain) {
            throw ValidationException::withMessages([
                'subdomain' => ['This subdomain is already taken.'],
            ]);
        }

        // Handle logo upload
        $logoPath = null;
        if ($request->hasFile('brand_logo')) {
            $logoPath = $request->file('brand_logo')->store('institution-logos', 'public');
        }

        Institution::create([
            'name' => $request->name,
            'subdomain' => strtolower($request->subdomain),
            'brand_logo' => $logoPath,
            'brand_color_primary' => $request->brand_color_primary ?? '#1d4ed8',
            'brand_color_accent' => $request->brand_color_accent ?? '#9333ea',
        ]);

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Institution created successfully!');
    }

    /**
     * Display the specified institution
     */
    public function show(Institution $institution)
    {
        $stats = [
            'total_users' => $institution->users()->count(),
            'total_departments' => $institution->departments()->count(),
            'pending_approvals' => $institution->users()->where('status', 'pending')->count(),
            'active_events' => $institution->events()->where('start_at', '>=', now())->count(),
        ];

        return view('admin.super.institutions.show', compact('institution', 'stats'));
    }

    /**
     * Show the form for editing the specified institution
     */
    public function edit(Institution $institution)
    {
        return view('admin.super.institutions.edit', compact('institution'));
    }

    /**
     * Update the specified institution
     */
    public function update(Request $request, Institution $institution)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'subdomain' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9-]+$/'],
            'brand_logo' => ['nullable', 'file', 'image', 'max:2048'], // 2MB max
            'brand_color_primary' => ['nullable', 'string', 'max:7'],
            'brand_color_accent' => ['nullable', 'string', 'max:7'],
        ];

        $validator = Validator::make($request->all(), $rules);
        $validator->validate();

        // Check if subdomain already exists (excluding current institution)
        $existingSubdomain = Institution::where('subdomain', $request->subdomain)
            ->where('id', '!=', $institution->id)
            ->first();
        
        if ($existingSubdomain) {
            throw ValidationException::withMessages([
                'subdomain' => ['This subdomain is already taken.'],
            ]);
        }

        // Handle logo upload
        $logoPath = $institution->brand_logo; // Keep existing logo by default
        if ($request->hasFile('brand_logo')) {
            // Delete old logo if it exists and is a file (not URL)
            if ($institution->brand_logo && !filter_var($institution->brand_logo, FILTER_VALIDATE_URL)) {
                \Storage::disk('public')->delete($institution->brand_logo);
            }
            $logoPath = $request->file('brand_logo')->store('institution-logos', 'public');
        }

        $institution->update([
            'name' => $request->name,
            'subdomain' => strtolower($request->subdomain),
            'brand_logo' => $logoPath,
            'brand_color_primary' => $request->brand_color_primary ?? '#1d4ed8',
            'brand_color_accent' => $request->brand_color_accent ?? '#9333ea',
        ]);

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Institution updated successfully!');
    }

    /**
     * Remove the specified institution
     */
    public function destroy(Institution $institution)
    {
        // Check if institution has users
        if ($institution->users()->count() > 0) {
            return redirect()->route('admin.institutions.index')
                ->with('error', 'Cannot delete institution with existing users. Please transfer or remove users first.');
        }

        // Check if institution has departments
        if ($institution->departments()->count() > 0) {
            return redirect()->route('admin.institutions.index')
                ->with('error', 'Cannot delete institution with existing departments. Please remove departments first.');
        }

        $institution->delete();

        return redirect()->route('admin.institutions.index')
            ->with('success', 'Institution deleted successfully!');
    }

    /**
     * Get a validator for institution data
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'subdomain' => ['required', 'string', 'max:50', 'regex:/^[a-z0-9-]+$/'],
            'brand_logo' => ['nullable', 'file', 'image', 'max:2048'], // 2MB max
            'brand_color_primary' => ['nullable', 'string', 'max:7'],
            'brand_color_accent' => ['nullable', 'string', 'max:7'],
        ], [
            'name.required' => 'Institution name is required.',
            'subdomain.required' => 'Subdomain is required.',
            'subdomain.regex' => 'Subdomain can only contain lowercase letters, numbers, and hyphens.',
            'brand_logo.image' => 'Logo must be an image file.',
            'brand_logo.max' => 'Logo file size must not exceed 2MB.',
            'brand_color_primary.max' => 'Primary color must be a valid hex color code.',
            'brand_color_accent.max' => 'Accent color must be a valid hex color code.',
        ]);
    }
}
