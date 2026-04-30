<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use App\Models\SkillCategory;
use App\Models\SwapRequest;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredUsers = User::where('is_available', true)
                            ->where('is_banned', false)
                            ->with('skillsOffered')
                            ->orderBy('average_rating', 'desc')
                            ->limit(8)
                            ->get();

        $popularSkills = Skill::where('is_active', true)
                              ->withCount('usersWhoOffer')
                              ->orderBy('users_who_offer_count', 'desc')
                              ->limit(12)
                              ->get();

        $featuredCategories = SkillCategory::where('is_active', true)
                                           ->where('is_featured', true)
                                           ->orderBy('sort_order')
                                           ->limit(8)
                                           ->get();

        $totalUsers = User::where('is_banned', false)->count();
        $totalSwaps = SwapRequest::where('status', 'completed')->count();
        $totalSkills = Skill::where('is_active', true)->count();

        return view('home', compact(
            'featuredUsers',
            'popularSkills',
            'featuredCategories',
            'totalUsers',
            'totalSwaps',
            'totalSkills'
        ));
    }

    public function search(Request $request)
    {
        $query = User::where('is_available', true)
                     ->where('is_banned', false);

        if ($request->filled('skill')) {
            $query->whereHas('skillsOffered', function ($q) use ($request) {
                $q->where('skills.name', 'like', '%' . $request->skill . '%');
            });
        }

        if ($request->filled('category')) {
            $query->whereHas('skillsOffered', function ($q) use ($request) {
                $q->where('skills.category', $request->category);
            });
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', '%' . $request->location . '%');
        }

        if ($request->filled('level')) {
            $query->whereHas('skillsOffered', function ($q) use ($request) {
                $q->wherePivot('level', $request->level);
            });
        }

        if ($request->filled('sort')) {
            match($request->sort) {
                'rating' => $query->orderBy('average_rating', 'desc'),
                'swaps' => $query->orderBy('completed_swaps', 'desc'),
                'newest' => $query->orderBy('created_at', 'desc'),
                default => $query->orderBy('average_rating', 'desc')
            };
        }

        $users = $query->with('skillsOffered')->paginate(12);
        $categories = SkillCategory::where('is_active', true)->get();

        return view('search', compact('users', 'categories'));
    }

    public function about()
    {
        return view('about');
    }

    public function contact()
    {
        return view('contact');
    }

    public function privacy()
    {
        return view('privacy');
    }

    public function terms()
    {
        return view('terms');
    }
}