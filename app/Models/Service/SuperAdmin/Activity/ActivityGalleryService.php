<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Activity;




use App\Models\Model\SuperAdmin\Activity\ActivityGallery;

class ActivityGalleryService
{
  protected $activityGallery;

  function __construct(ActivityGallery $activityGallery)
  {
      $this->activityGallery = $activityGallery;
  }

  public function create(array $data)
  {
      try{
//          dd($data);
         return  $activityGallery = $this->activityGallery->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $activityGallery = $this->activityGallery->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $activityGallery = $this->activityGallery->find($id);
            return  $activityGallery = $activityGallery->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $activityGallery = $this->activityGallery->find($id);
            return  $activityGallery = $activityGallery->delete();
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    /**
     * Paginate all Product PageList
     *
     * @param array $filter
     * @return Collection
     */
    public function paginate($id,array $filter = [])
    {
        $filter['limit'] = 25;
        return $this->activityGallery->orderBy('order')->where('activity_id',$id)->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->activityGallery->all();
    }

    public function updateStatus($ids,$status)
    {
        return $this->activityGallery->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->activityGallery->whereIn('id',$ids)->delete();
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->activityGallery->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }