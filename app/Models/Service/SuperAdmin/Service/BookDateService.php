<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Service;




use App\Models\Model\SuperAdmin\Service\BookDate;


class BookDateService
{
  protected $bookDate;

  function __construct(BookDate $bookDate)
  {
      $this->bookDate = $bookDate;
  }

  public function create(array $data)
  {
      try{
         return  $bookDate = $this->bookDate->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $bookDate = $this->bookDate->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $bookDate = $this->bookDate->find($id);
            return  $bookDate = $bookDate->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $bookDate = $this->bookDate->find($id);
            return  $bookDate = $bookDate->delete();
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
        return $this->bookDate->orderBy('order')->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->bookDate->all();
    }
    public function updateStatus($ids,$status)
    {
        return $this->bookDate->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->bookDate->whereIn('id',$ids)->delete();
    }
    public function bookDateByCategory($id)
    {
        $filter['limit'] = 25;
        return $this->bookDate->whereCategoryId($id)->paginate($filter['limit']);
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->bookDate->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }