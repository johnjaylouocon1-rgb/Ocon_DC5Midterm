<?php

namespace Tests\Unit;

use App\Models\Rental;
use Tests\TestCase;

class RentalTest extends TestCase
{
    public function test_rental_has_user_relationship()
    {
        $rental = new Rental();

        $this->assertTrue(method_exists($rental, 'user'));
    }
}
