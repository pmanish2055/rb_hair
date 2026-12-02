<?php


namespace App\Models\Service\SuperAdmin\Career;




use App\Http\Controllers\ImageController;
use App\Models\Model\SuperAdmin\Career\Career;


class CareerService
{
  protected $career;
  protected $imageController;

  function __construct(Career $career, ImageController $imageController)
  {
      $this->career = $career;
      $this->imageController=$imageController;
  }

  public function create(array $data)
  {
      try{
//          dd($data);
         return  $career = $this->career->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $career = $this->career->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $career = $this->career->find($id);
            return  $career = $career->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $career = $this->career->find($id);
            return  $career = $career->delete();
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
        return $this->career->orderBy('order')->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->career->all();
    }

    public function updateStatus($ids,$status)
    {
        return $this->career->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->career->whereIn('id',$ids)->delete();
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->career->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }