<?php

namespace App\Repositories;

use App\Models\Seller;
use App\Interface\SellerRepositoryInterface;

class SellerRepository implements SellerRepositoryInterface
{
    public function getAllSellers()
    {
        return Seller::latest()->get();
    }
}
