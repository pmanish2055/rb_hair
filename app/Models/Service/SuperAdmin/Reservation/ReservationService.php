<?php

namespace App\Models\Service\SuperAdmin\Reservation;
use App\Models\Model\SuperAdmin\Reservation\Reservation;


class ReservationService
{
  protected $reservation;

  function __construct(Reservation $reservation)
  {
      $this->reservation = $reservation;
  }

  public function create(array $data)
  {
      try{
         return  $reservation = $this->reservation->create($data);
      }
      catch (\Exception $e)
      {
         return false;
      }
  }

    public function find($id)
    {
        try{
           return  $reservation = $this->reservation->find($id);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function update($id,array $data)
    {
        try{
            $reservation = $this->reservation->find($id);
            return  $reservation = $reservation->update($data);
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    public function delete($id)
    {
        try{
            $banner = $this->reservation->find($id);
            return  $banner = $banner->delete();
        }
        catch (\Exception $e)
        {
            return false;
        }
    }

    /**
     * Paginate booking list for admin.
     *
     * @param array $filter
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function paginate(array $filter = [])
    {
        $limit = $filter['limit'] ?? 20;

        return $this->reservation
            ->where('status', 'active')
            ->orderByDesc('booking_date')
            ->orderByDesc('created_at')
            ->paginate($limit);
    }

    /**
     * Get all Product Categorys
     *
     * @return Collection
     */
    public function all()
    {
        return $this->reservation->all();
    }
    public function updateStatus($ids,$status)
    {
        return $this->reservation->whereIn('id',$ids)->update(array('status'=>$status));
    }
    public function deletePost($ids)
    {
        return $this->reservation->whereIn('id',$ids)->delete();
    }
    public function reservationByCategory($id)
    {
        $filter['limit'] = 25;
        return $this->reservation->whereCategoryId($id)->paginate($filter['limit']);
    }
    public function search($key)
    {
        $filter['limit']=25;
        return $this->reservation->where(function($query) use ($key) {
            $terms = explode('-', $key);
            foreach ($terms as $t) {
                $query->where('title', 'LIKE', '%' . $t . '%');
            }
        })->paginate($filter['limit']);
    }
 }