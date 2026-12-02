<?php

namespace App\Models\Service\SuperAdmin\Banner;

use App\Models\Model\SuperAdmin\Banner\SectionBanner;

class SectionBannerService
{
    protected $sectionBanner;

    function __construct(SectionBanner $sectionBanner)
    {
        $this->sectionBanner = $sectionBanner;
    }

    public function create(array $data)
    {
        try {
            return $this->sectionBanner->create($data);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function find($id)
    {
        try {
            return $this->sectionBanner->find($id);
        } catch (\Exception $e) {
            return false;
        }
    }

    public function update($id, array $data)
    {
        try {
            $sectionBanner = $this->sectionBanner->find($id);

            return $sectionBanner ? $sectionBanner->update($data) : false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function delete($id)
    {
        try {
            $sectionBanner = $this->sectionBanner->find($id);

            return $sectionBanner ? $sectionBanner->delete() : false;
        } catch (\Exception $e) {
            return false;
        }
    }

    public function paginate(array $filter = [])
    {
        $filter['limit'] = 25;

        return $this->sectionBanner->orderBy('order', 'asc')->paginate($filter['limit']);
    }

    public function all()
    {
        return $this->sectionBanner->orderBy('order', 'asc')->get();
    }

    public function search($key)
    {
        $filter['limit'] = 25;

        return $this->sectionBanner->where(function ($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $term) {
                $query->where('title', 'LIKE', '%' . $term . '%');
            }
        })->orderBy('order', 'asc')->paginate($filter['limit']);
    }
}
