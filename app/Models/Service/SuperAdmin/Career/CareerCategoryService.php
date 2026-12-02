<?php

namespace App\Models\Service\SuperAdmin\Career;




use App\Models\Model\SuperAdmin\Career\CareerCategory;


class CareerCategoryService
{
  protected $careerCategory;

  function __construct(CareerCategory $careerCategory)
  {
      $this->careerCategory = $careerCategory;
  }

  public function create(array $data)
  {
      try{
         return  $careerCategory = $this->careerCategory->create($data);
      }
      catch (\Exception $e)
      {
          return false;
      }
  }

    public function find($id)
    {
        try{
           return  $careerCategory = $this->careerCategory->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $careerCategory = $this->careerCategory->find($id);
            return  $careerCategory = $careerCategory->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $careerCategory = $this->careerCategory->find($id);
            return  $careerCategory = $careerCategory->delete();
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
        return $this->careerCategory->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->careerCategory->all();
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->careerCategory->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }

 }