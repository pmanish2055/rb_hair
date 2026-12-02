<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Testimonial;




use App\Models\Model\SuperAdmin\Testimonial\Testimonial;


class TestimonialService
{
  protected $testimonial;

  function __construct(Testimonial $testimonial)
  {
      $this->testimonial = $testimonial;
  }

  public function create(array $data)
  {
      try{
//          dd($data);
         return  $testimonial = $this->testimonial->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $testimonial = $this->testimonial->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $testimonial = $this->testimonial->find($id);
            return  $testimonial = $testimonial->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $testimonial = $this->testimonial->find($id);
            return  $testimonial = $testimonial->delete();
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
        return $this->testimonial->orderBy('order')->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->testimonial->all();
    }
    public function updateStatus($ids,$status)
    {
        return $this->testimonial->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->testimonial->whereIn('id',$ids)->delete();
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->testimonial->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('name', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }