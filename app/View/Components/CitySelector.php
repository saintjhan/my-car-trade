<?php

namespace App\View\Components;

use App\Models\City;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class CitySelector extends Component
{
    /**
     * Create a new component instance.
     */
   public function __construct(public $value = null, public $stateId = null)
    {
        //
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $cities = $this->stateId
            ? City::where('state_id', $this->stateId)->get()
            : collect();

        return view('components.selector',[
            "items" => $cities,
            "name" => "city_id",
            "placeholder" => "City",
            "value" => $this->value,
        ]);
    }
}
