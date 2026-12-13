<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Service;

class ServiceController extends Controller
{
    // API 1: Get all services with main attributes
    public function index()
    {
        $services = Service::select(
            'id',
            'name',
            'category',
            'price'
        )->get();

        return response()->json($services, 200);
    }

    // API 2: Get full details of a specific service
    public function show($id)
    {
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found'
            ], 404);
        }

        return response()->json($service, 200);
    }
}