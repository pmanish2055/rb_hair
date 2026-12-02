<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Service;



use App\Models\Model\SuperAdmin\Service\CategoryGallery;

class CategoryGalleryService
{
  protected $categoryGallery;

  function __construct(CategoryGallery $categoryGallery)
  {
      $this->categoryGallery = $categoryGallery;
  }

  public function create(array $data)
  {
      try{
//          dd($data);
         return  $categoryGallery = $this->categoryGallery->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $categoryGallery = $this->categoryGallery->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $categoryGallery = $this->categoryGallery->find($id);
            return  $categoryGallery = $categoryGallery->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $categoryGallery = $this->categoryGallery->find($id);
            return  $categoryGallery = $categoryGallery->delete();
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
        return $this->categoryGallery->orderBy('order')->where('category_id',$id)->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->categoryGallery->all();
    }

    public function updateStatus($ids,$status)
    {
        return $this->categoryGallery->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->categoryGallery->whereIn('id',$ids)->delete();
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->categoryGallery->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }