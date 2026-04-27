<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Frontend;
use App\Models\Order;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class OrderController extends Controller
{
	public  function index()
	{
		$pageTitle    = 'Manage All Orders';
		$emptyMessage = 'No orders found';
		$orders       = self::orderData();
		return view('admin.order.index', compact('pageTitle', 'emptyMessage', 'orders'));
	}

	public  function pending()
	{
		$pageTitle    = 'Pending All Orders';
		$emptyMessage = 'No pending orders found';
		$orders       = self::orderData('pending');
		return view('admin.order.index', compact('pageTitle', 'emptyMessage', 'orders'));
	}

	public  function rejected()
	{
		$pageTitle    = 'Manage Rejected Orders';
		$emptyMessage = 'No rejected orders found';
		$orders       = self::orderData('rejected');
		return view('admin.order.index', compact('pageTitle', 'emptyMessage', 'orders'));
	}
	public  function completed()
	{
		$pageTitle    = 'Manage Completed Orders';
		$emptyMessage = 'No orders found';
		$orders       = self::orderData('completed');
		return view('admin.order.index', compact('pageTitle', 'emptyMessage', 'orders'));
	}

	private static function orderData($scope = null)
	{
		$orders = Order::query();

		if ($scope) {
			$orders->$scope();
		}

		return $orders->with(['orderby', 'product', 'soldby'])->paginate(getPaginate());
	}
}
