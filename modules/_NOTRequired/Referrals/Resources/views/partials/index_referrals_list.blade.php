<div class="card " bis_skin_checked="1">
    <div class="card-header card-header-stretch" bis_skin_checked="1">
        <div class="card-title" bis_skin_checked="1">
            <h3>Referred Users</h3>
        </div>       
    </div>
    
    <div id="kt_referred_users_tab_content" class="tab-content" >
        <div id="kt_referrals_1" class="card-body p-0 tab-pane fade show active" role="tabpanel" bis_skin_checked="1" aria-labelledby="kt_referrals_tab_1">
            <div class="table-responsive" bis_skin_checked="1">
                <!--begin::Table-->
                <table class="table table-row-bordered align-middle gy-6">
                    <!--begin::Thead-->
                    <thead class="border-bottom border-gray-200 fs-6 fw-bold bg-lighten">
                        <tr>
                            <th class="min-w-125px ps-9">Company</th>
                            <th class="min-w-125px px-0">User</th>
                            <th class="min-w-125px">Date</th>
                            <th class="min-w-125px">Bonus</th>
                            <th class="min-w-125px">Plan</th>
                            <th class="min-w-125px ps-0">Profit</th>
                        </tr>
                    </thead>
                    <!--end::Thead-->

                    <!--begin::Tbody-->
                    <tbody class="fs-6 fw-semibold text-gray-600">
                        @forelse ($referrals as $referall)
                            <tr>
                                <td class="ps-9">{{$referall->client->company->name}}</td>
                                <td>{{$referall->client->name}}</td>
                                <td>{{$referall->created_at->format('d-m-Y')}}</td>
                                {{-- TODO --}}
                                <td>0</td> 
                                <td>
                                    {{ $referall->client->company->getPlanAttribute()['plan']['name'] }} - 
                                    {{ $referall->client->company->getPlanAttribute()['plan']['period'] == 1 ? 'Mensual' : 'Anual' }} 
                                </td>
                                {{-- TODO --}}
                                <td>0</td>
                            </tr>                                
                        @empty
                            <tr class="text-center">
                                <td>Aún no tienes referidos!! </td>
                            </tr>
                        @endforelse                                
                    </tbody>
                    <!--end::Tbody-->
                </table>
                {{ $referrals->links() }}
                <!--end::Table-->
            </div>
        </div>
    </div>
</div>