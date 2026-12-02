<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Destination;




use App\Models\Model\SuperAdmin\Destination\Destination;
use App\Models\Model\SuperAdmin\Trip\Trip;


class DestinationService
{
  protected $destination;
  protected $trip;

  function __construct(Destination $destination, Trip $trip)
  {
      $this->destination = $destination;
      $this->trip=$trip;
  }

  public function create(array $data)
  {
      try{
         return  $destination = $this->destination->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $destination = $this->destination->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $destination = $this->destination->find($id);
            return  $destination = $destination->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $this->destination->where('parent_id',$id)->delete();
            $destination = $this->destination->find($id);
            return  $destination = $destination->delete();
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
    public function paginate(array $filter = [])
    {
        $filter['limit'] = 25;
        return $this->destination->orderBy('order','asc')->where('parent_id',0)->paginate($filter['limit']);
    }
    public function parentPaginate($id){
        $filter['limit'] = 25;
        return $this->destination->orderBy('order','asc')->where('parent_id',$id)->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->destination->all();
    }
    public function updateStatus($ids,$status)
    {
        return $this->destination->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->destination->whereIn('id',$ids)->delete();
    }
    public function destinationByCategory($id)
    {
        $filter['limit'] = 25;
        return $this->destination->whereCategoryId($id)->paginate($filter['limit']);
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->destination->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }