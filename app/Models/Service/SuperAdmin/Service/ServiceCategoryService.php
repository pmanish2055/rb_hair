<?php
/**
 * Created by PhpStorm.
 * User: Suresh
 * Date: 8/2/2018
 * Time: 11:12 AM
 */

namespace App\Models\Service\SuperAdmin\Service;




use App\Models\Model\SuperAdmin\Service\ServiceCategory;


class ServiceCategoryService
{
    protected $serviceCategory;

    function __construct(ServiceCategory $serviceCategory)
    {
        $this->serviceCategory = $serviceCategory;
    }

    public function create(array $data)
    {
        try{
            return  $serviceCategory = $this->serviceCategory->create($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function find($id)
    {
        try{
            return  $serviceCategory = $this->serviceCategory->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $serviceCategory = $this->serviceCategory->find($id);
            return  $serviceCategory = $serviceCategory->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $this->serviceCategory->where('parent_id',$id)->delete();
            $serviceCategory = $this->serviceCategory->find($id);
            return  $serviceCategory = $serviceCategory->delete();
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
        return $this->serviceCategory->orderBy('order','asc')->where('parent_id',0)->paginate($filter['limit']);
    }
    public function parentPaginate($id){
        $filter['limit'] = 25;
        return $this->serviceCategory->orderBy('order','asc')->where('parent_id',$id)->paginate($filter['limit']);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->serviceCategory->get();
    }
    public function updateStatus($ids,$status)
    {
        return $this->serviceCategory->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->serviceCategory->whereIn('id',$ids)->delete();
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->serviceCategory->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
}