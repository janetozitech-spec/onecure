<table>
    <thead>
        <tr>
            <th>Username</th>
            <th>Payer</th>
            <th>Transaction Id</th>
            <th>Type</th>
            <th>Post Balance</th>
            <th>Amount</th>
            <th>Remark</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @foreach($transactions as $transaction)
        <tr>
            <td>{{$transaction->user ? $transaction->user->username : 'N/A'}}</td>
            <td>{{$transaction->payer ? $transaction->payer->username : 'N/A'}}</td>
            <td>{{strtoupper($transaction->trx)}}</td>
            <td>
               @if($transaction->trx_type == '-')
                <b>Debit</b>
               @endif 
               @if($transaction->trx_type == '+')
                <b>Credit</b>
               @endif </td>
            <td>{{showAmount($transaction->amount)}} {{ $general->cur_text }}</td>          
            <td>{{showAmount($transaction->post_balance)}} {{ $general->cur_text }}</td>          
            <td> {{$transaction->details}}</td>          
            <td> {{\Carbon\Carbon::parse($transaction->created_at)->format('Y-m-d')}}</td>          

        </tr>
        @endforeach
    </tbody>
</table>
