<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Product;




use App\Models\Model\SuperAdmin\Product\ProductCategory;


class ProductCategoryService
{
    protected $productCategory;

    function __construct(ProductCategory $productCategory)
    {
        $this->productCategory = $productCategory;
    }

    public function create(array $data)
    {
        try{
            return  $productCategory = $this->productCategory->create($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function find($id)
    {
        try{
            return  $productCategory = $this->productCategory->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $productCategory = $this->productCategory->find($id);
            return  $productCategory = $productCategory->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $this->productCategory->where('parent_id',$id)->delete();
            $productCategory = $this->productCategory->find($id);
            return  $productCategory = $productCategory->delete();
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
        return $this->productCategory->orderBy('order','asc')->where('parent_id',0)->paginate($filter['limit']);
    }
    public function parentPaginate($id){
        $filter['limit'] = 25;
        return $this->productCategory->orderBy('order','asc')->where('parent_id',$id)->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->productCategory->get();
    }
    public function updateStatus($ids,$status)
    {
        return $this->productCategory->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->productCategory->whereIn('id',$ids)->delete();
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->productCategory->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
}