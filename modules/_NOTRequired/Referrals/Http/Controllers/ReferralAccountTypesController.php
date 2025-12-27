<?php

namespace Modules\Referrals\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Routing\Controller;

use Modules\Referrals\Http\Resources\ReferralAccountTypesResource;
use Modules\Referrals\Http\Requests\SaveReferralAccountTypes;
use Modules\Referrals\Models\ReferralAccountTypes;
use Modules\Referrals\Http\Traits\UtilTrait;
use Illuminate\Support\Facades\File;

class ReferralAccountTypesController extends Controller
{
    use UtilTrait;

    /**
     * Display a listing of the resource.
     * @return Response
     */
    public function index()
    {
        $this->authAdminChecker();

       return view('referrals::admin.account_types.index', [
            "tabs" => $this->getMenuAdminTabs('account_types'),
            "account_types" => ReferralAccountTypesResource::collection(ReferralAccountTypes::query()->paginate())
        ]);
    }

    /**
     * Show the form for creating a new resource.
     * @return Response
     */
    public function create()
    {
        $this->authAdminChecker();

        return view('referrals::admin.account_types.create');
    }

    public function store(SaveReferralAccountTypes $request)
    {
        $this->authAdminChecker();
        
        $imageName = time().'.'.$request->logo->extension();
        $request->logo->move(public_path('uploads/settings'), $imageName);   
                
        $data = [
            'name' => $request->name,
            'logo' => 'uploads/settings/'.$imageName,
            'description' => $request->description,
            'contains_name' => $request->has('contains_name'),
            'contains_email' => $request->has('contains_email'),
            'contains_dni' => $request->has('contains_dni'),
            'contains_bank_name' => $request->has('contains_bank_name'),
            'contains_bank_number' => $request->has('contains_bank_number'),
            'contains_routing_number' => $request->has('contains_routing_number'),
        ];

        ReferralAccountTypes::create($data);

        return redirect()->route('referrals_account_type.index');
    }

    public function edit($id)
    {
        $this->authAdminChecker();

        $model = ReferralAccountTypes::findOrFail($id);  

        return view('referrals::admin.account_types.edit', ['model' => $model]);
    }

    public function update(SaveReferralAccountTypes $request, $id)
    {
        $this->authAdminChecker();
        
        $model = ReferralAccountTypes::findOrFail($id);

        if($request->has('is_toggle_account_type'))
        {
            $model->update(['enable' => !$model->enable]);
            return response()->json(['success' => true], 200);
        }

        $model->name = $request->name;
        $model->description = $request->description;
        $model->contains_name = $request->has('contains_name');
        $model->contains_email = $request->has('contains_email');
        $model->contains_dni = $request->has('contains_dni');
        $model->contains_bank_name = $request->has('contains_bank_name');
        $model->contains_bank_number = $request->has('contains_bank_number');
        $model->contains_routing_number = $request->has('contains_routing_number');
        
        if($request->hasFile('logo'))
        {
            File::delete(public_path($model->logo));

            $imageName = time().'.'.$request->logo->extension();
            $request->logo->move(public_path('uploads/settings'), $imageName);
            $model->logo = 'uploads/settings/'.$imageName;
        }

        $model->update();

        return redirect()->route('referrals_account_type.index');
    }
    
}
