<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;
use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use Illuminate\Support\Facades\Storage;

class CarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $cars = Car::paginate(2);
         return view('theme.admin.car.manage',compact('cars'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
       return view('theme.admin.car.add');
    }

    /**
     * Store a newly created resource in storage.
     */
   public function store(StoreCarRequest $request){
       $carData = $request->validated();
         if($request->hasFile('image')){

        $image = $request->image;
        // 2- change its current name
        $newImageName = time().'-'.$image->getClientOriginalName();
        // 3-move image to my project
        $image->storeAs('cars',$newImageName,'public');
        // 4- save new name to database record
        $carData['image'] = $newImageName;
         }
        $carData['status']='Available';
       Car::create($carData);

       return to_route('car.index')->with('status','Car Added Successfully');
        
    }


    /**
     * Display the specified resource.
     */
    public function show(Car $car)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
      public function edit(Car $car){
       
         return view('theme.admin.car.edit',compact('car'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCarRequest  $request, Car $car)
    {
       
         $carData = $request->validated();
         if($request->hasFile('image')){
            // 1- delete old image
            Storage::delete("public/cars/$car->image");
            // 2- change its current name
            $image = $request->image;
            $newImageName = time().'-'.$image->getClientOriginalName();
            // 3-move image to my project
            $image->storeAs('cars',$newImageName,'public');
            // 4- save new name to database record
            $carData['image'] = $newImageName;
            }
           
        $car->update($carData);

       return to_route('car.index')->with('status','Car Updated Successfully');
    }



    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Car $car)
    {
        //remove image
        Storage::delete("public/cars/$car->image");
        //delete car from db
        $car->delete();
        return to_route('car.index')->with('status','Your Blog deleted successfully');
    }
}
