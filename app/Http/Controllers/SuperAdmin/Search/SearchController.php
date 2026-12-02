<?php

namespace App\Http\Controllers\SuperAdmin\Search;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $key = trim((string) $request->get('key', ''));
        $groups = [];

        if ($key !== '') {
            $like = '%' . $key . '%';

            $groups = array_values(array_filter([
                $this->group('Reservations', 'fa-calendar-check',
                    DB::table('reservations')
                        ->where(function ($query) use ($like) {
                            $query->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like)
                                ->orWhere('number', 'like', $like);
                        })
                        ->orderByDesc('booking_date')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            $timestamp = $row->booking_date ? strtotime($row->booking_date) : false;
                            $date = $timestamp ? date('d M Y', $timestamp) : '';
                            $meta = trim($date . ($row->booking_time ? ' · ' . $row->booking_time : ''));
                            return [
                                'title' => $row->name ?: ('Booking #' . $row->id),
                                'meta' => $meta,
                                'url' => route('reservation.further.details', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Clients', 'fa-user-friends',
                    DB::table('clients')
                        ->where(function ($query) use ($like) {
                            $query->where('name', 'like', $like)
                                ->orWhere('phone', 'like', $like)
                                ->orWhere('email', 'like', $like);
                        })
                        ->orderBy('name')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->name ?: ('Client #' . $row->id),
                                'meta' => trim(($row->phone ?: '') . ($row->email ? ' · ' . $row->email : '')),
                                'url' => route('clients.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Services', 'fa-cut',
                    DB::table('services')
                        ->where('title', 'like', $like)
                        ->orderBy('title')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->title,
                                'meta' => 'Service #' . $row->id . ($row->price ? ' · $' . $row->price : ''),
                                'url' => route('service.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Service Categories', 'fa-tags',
                    DB::table('service_categories')
                        ->where('title', 'like', $like)
                        ->orderBy('title')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->title,
                                'meta' => 'Category #' . $row->id,
                                'url' => route('service-category.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Staff', 'fa-user-tie',
                    DB::table('staffs')
                        ->where('staff_name', 'like', $like)
                        ->orderBy('staff_name')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->staff_name,
                                'meta' => $row->status === 'active' ? 'Active staff' : 'Inactive staff',
                                'url' => route('staff.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Users', 'fa-user-shield',
                    DB::table('users')
                        ->where(function ($query) use ($like) {
                            $query->where('name', 'like', $like)
                                ->orWhere('email', 'like', $like)
                                ->orWhere('username', 'like', $like);
                        })
                        ->orderBy('name')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->name,
                                'meta' => trim(($row->email ?: '') . ($row->role ? ' · ' . ucfirst($row->role) : '')),
                                'url' => route('user.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Products', 'fa-box',
                    DB::table('products')
                        ->where('title', 'like', $like)
                        ->orderBy('title')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->title,
                                'meta' => 'Product #' . $row->id,
                                'url' => route('product.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Blog Posts', 'fa-newspaper',
                    DB::table('blogs')
                        ->where('title', 'like', $like)
                        ->orderBy('title')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->title,
                                'meta' => trim(($row->author ? 'By ' . $row->author : '') . ($row->status ? ' · ' . ucfirst($row->status) : '')),
                                'url' => route('blog.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Banners', 'fa-image',
                    DB::table('section_banners')
                        ->where('title', 'like', $like)
                        ->orderBy('title')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->title,
                                'meta' => ucwords(str_replace('_', ' ', (string) $row->placement)),
                                'url' => route('section-banner.edit', $row->id),
                            ];
                        })->all()
                ),
                $this->group('Pages', 'fa-file-alt',
                    DB::table('pages')
                        ->where('title', 'like', $like)
                        ->orderBy('title')
                        ->limit(6)
                        ->get()
                        ->map(function ($row) {
                            return [
                                'title' => $row->title,
                                'meta' => $row->slug ? '/' . $row->slug : 'Page #' . $row->id,
                                'url' => route('page.edit', $row->id),
                            ];
                        })->all()
                ),
            ]));
        }

        return view('super-admin.search.index', compact('key', 'groups'));
    }

    private function group($label, $icon, $items)
    {
        if (empty($items)) {
            return null;
        }

        return [
            'label' => $label,
            'icon' => $icon,
            'items' => $items,
        ];
    }
}
