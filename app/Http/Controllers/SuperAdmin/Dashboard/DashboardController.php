<?php

namespace App\Http\Controllers\SuperAdmin\Dashboard;

use App\Models\Service\SuperAdmin\Banner\BannerService;
use App\Models\Service\SuperAdmin\Team\TeamService;
use App\Models\Service\SuperAdmin\Testimonial\TestimonialService;
use App\Models\Service\SuperAdmin\User\UserService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Model\SuperAdmin\Reservation\Reservation;

class DashboardController extends Controller
{
    protected $user;
    protected $testimonials;
    protected $banners;
    protected $team;
    function __construct(UserService $user, TestimonialService $testimonials, BannerService $banners, TeamService $team)
    {
        $this->user=$user;
        $this->testimonials=$testimonials;
        $this->banners=$banners;
        $this->team=$team;
    }

    public function index()
    {
        $users = $this->user->paginate();
        $testimonials = $this->testimonials->all()->count();
        $banners = $this->banners->all()->count();
        $team = $this->team->all()->count();
        $newBooking = Reservation::where('is_read', 'no')->get();

        return view('super-admin.index', compact('users', 'testimonials', 'banners', 'team', 'newBooking'));
    }

    public function main()
    {
        $users = $this->user->paginate();
        $testimonials = $this->testimonials->all()->count();
        $banners = $this->banners->all()->count();
        $team = $this->team->all()->count();
        $newBooking = Reservation::where('is_read', 'no')->get();

        return view('super-admin.index', compact('users', 'testimonials', 'banners', 'team', 'newBooking'));
    }
}
