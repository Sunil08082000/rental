<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use App\Models\Blog;
use App\Models\City;
use App\Models\Faq;
use App\Models\Property;
use App\Models\Review;
use App\Models\Room;
use App\Models\SubscriptionPlan;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class PublicController extends Controller
{
    public function home()
    {
        $banners = Banner::where('is_active', true)->orderBy('sort_order')->get();
        $cities = City::where('is_popular', true)->take(6)->get();
        $featuredRooms = Room::with(['property', 'owner', 'reviews'])
            ->where('is_featured', true)
            ->where('available_status', 'vacant')
            ->take(6)
            ->get();
        $subscriptionPlans = SubscriptionPlan::where('is_active', true)->get();
        $latestBlogs = Blog::where('is_published', true)->take(3)->get();

        return view('public.home', compact('banners', 'cities', 'featuredRooms', 'subscriptionPlans', 'latestBlogs'));
    }

    public function searchRooms(Request $request)
    {
        $query = Room::with(['property', 'owner', 'reviews'])->where('available_status', 'vacant');

        // Location search
        if ($request->filled('location')) {
            $loc = $request->location;
            $query->whereHas('property', function ($q) use ($loc) {
                $q->where('city', 'like', "%{$loc}%")
                  ->orWhere('area', 'like', "%{$loc}%")
                  ->orWhere('address', 'like', "%{$loc}%")
                  ->orWhere('pincode', 'like', "%{$loc}%");
            });
        }

        // City filter
        if ($request->filled('city')) {
            $query->whereHas('property', function ($q) use ($request) {
                $q->where('city', $request->city);
            });
        }

        // Budget filters
        if ($request->filled('min_price')) {
            $query->where('monthly_rent', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('monthly_rent', '<=', $request->max_price);
        }

        // Room type filter
        if ($request->filled('room_type')) {
            $query->where('room_type', $request->room_type);
        }

        // Gender preference
        if ($request->filled('gender')) {
            $query->where(function ($q) use ($request) {
                $q->where('gender_preference', $request->gender)
                  ->orWhere('gender_preference', 'any');
            });
        }

        // Sort by
        if ($request->filled('sort')) {
            switch ($request->sort) {
                case 'price_low':
                    $query->orderBy('monthly_rent', 'asc');
                    break;
                case 'price_high':
                    $query->orderBy('monthly_rent', 'desc');
                    break;
                case 'popular':
                    $query->orderBy('views_count', 'desc');
                    break;
                default:
                    $query->latest();
            }
        } else {
            $query->latest();
        }

        $rooms = $query->paginate(9)->withQueryString();
        $cities = City::all();

        return view('public.search-rooms', compact('rooms', 'cities'));
    }

    public function roomDetails($id)
    {
        $room = Room::with(['property', 'owner', 'reviews.tenant'])->findOrFail($id);
        $room->increment('views_count');

        $relatedRooms = Room::with(['property', 'owner'])
            ->where('id', '!=', $room->id)
            ->where('available_status', 'vacant')
            ->take(3)
            ->get();

        $isWishlisted = false;
        if (auth()->check() && auth()->user()->isTenant()) {
            $isWishlisted = Wishlist::where('tenant_id', auth()->id())->where('room_id', $room->id)->exists();
        }

        return view('public.room-details', compact('room', 'relatedRooms', 'isWishlisted'));
    }

    public function about()
    {
        return view('public.about');
    }

    public function features()
    {
        return view('public.features');
    }

    public function pricing()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        return view('public.pricing', compact('plans'));
    }

    public function contact()
    {
        return view('public.contact');
    }

    public function submitContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string',
        ]);

        return back()->with('success', 'Thank you for reaching out! Our rental support team will contact you within 24 hours.');
    }

    public function faqs()
    {
        $faqs = Faq::orderBy('sort_order')->get();
        return view('public.faqs', compact('faqs'));
    }

    public function blogs()
    {
        $blogs = Blog::where('is_published', true)->latest()->paginate(6);
        return view('public.blogs.index', compact('blogs'));
    }

    public function blogDetail($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();
        $recentBlogs = Blog::where('id', '!=', $blog->id)->where('is_published', true)->take(3)->get();
        return view('public.blogs.show', compact('blog', 'recentBlogs'));
    }

    public function privacy()
    {
        return view('public.privacy');
    }

    public function terms()
    {
        return view('public.terms');
    }
}
