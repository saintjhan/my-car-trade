<?php

namespace App\View\Components;

use App\Models\Model;
use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ModelSelector extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(public $value = null, public $makerId = null)
    {

    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        $models = $this->makerId
            ? Model::where('maker_id', $this->makerId)->get()
            : collect();

        return view('components.selector', [
            "items"=> $models,
            "name"=>"model_id",
            "placeholder" => "Model",
            "value" => $this->value,
        ]);
    }
}
