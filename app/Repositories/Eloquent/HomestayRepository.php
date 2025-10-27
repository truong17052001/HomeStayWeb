<?php
// Implementation
namespace App\Repositories\Eloquent;

use App\Models\Homestay;
use App\Repositories\Interfaces\HomestayRepositoryInterface;

class HomestayRepository implements HomestayRepositoryInterface {
    public function all() { return Homestay::all(); }
    public function find($id) { return Homestay::findOrFail($id); }
    public function create(array $data) { return Homestay::create($data); }
    public function update($id, array $data) {
        $homestay = $this->find($id);
        $homestay->update($data);
        return $homestay;
    }
    public function delete($id) { return Homestay::destroy($id); }
}
