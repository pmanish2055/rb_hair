<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Product;




use App\Models\Model\SuperAdmin\Product\Product;


class ProductService
{
  protected $product;

  function __construct(Product $product)
  {
      $this->product = $product;
  }

  public function create(array $data)
  {
      try{
         return  $product = $this->product->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $product = $this->product->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $product = $this->product->find($id);
            return  $product = $product->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $product = $this->product->find($id);
            return  $product = $product->delete();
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
        return $this->product->orderBy('order')->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->product->all();
    }
    public function updateStatus($ids,$status)
    {
        return $this->product->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->product->whereIn('id',$ids)->delete();
    }
    public function productByDestination($id)
    {
        $filter['limit'] = 25;
        return $this->product->whereRaw('FIND_IN_SET('.$id.',destination)')->paginate($filter['limit']);
    }
    public function productByCategory($id)
    {
        $filter['limit'] = 25;
        return $this->product->whereRaw('FIND_IN_SET('.$id.',category)')->paginate($filter['limit']);
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->product->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }