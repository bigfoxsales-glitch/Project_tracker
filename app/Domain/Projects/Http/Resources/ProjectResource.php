<?php

namespace App\Domain\Projects\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProjectResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return ['id'=>$this->id,'sales_order_number'=>$this->sales_order_number,'title'=>$this->title,'status'=>$this->status,'health_status'=>$this->health_status,'budget_limit'=>$this->budget_limit,'approved_expense_total'=>$this->approved_expense_total,'customer'=>$this->whenLoaded('customer')];
    }
}
