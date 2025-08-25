<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Customer;
use App\Models\Movie;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with(['customer', 'movie'])->paginate(10);
        return view('orders.index', compact('orders'));
    }

    public function create()
    {
        $customers = Customer::all();
        $movies = Movie::all();
        return view('orders.create', compact('customers', 'movies'));
    }

    public function store(Request $request)
        {
            // Validate inputs
            $validatedData = $request->validate([
                'customer_id' => 'required|exists:customers,id',
                'movie_id'    => 'required|exists:movies,id',
                'quantity'    => 'required|integer|min:1',
                'order_date'  => 'required|date',
                'status'      => 'required|in:pending,completed,cancelled',
                'show_date'   => 'nullable|date_format:H:i',
            ]);

            // Convert order_date to proper format for database
            $validatedData['order_date'] = date('Y-m-d H:i:s', strtotime($validatedData['order_date']));

            // Create order
            Order::create($validatedData);

            return redirect()->route('orders.index')->with('success', 'Order created successfully.');
        }

        public function edit($id)
        {
            $order = Order::findOrFail($id);
            $customers = Customer::all();
            $movies = Movie::all();
            return view('orders.edit', compact('order', 'customers', 'movies'));
        }

    public function update(Request $request, $id)
    {
        // Manually retrieve all fields
        $order = Order::findOrFail($id);

        $order->customer_id = $request->input('customer_id');
        $order->movie_id    = $request->input('movie_id');
        $order->quantity    = $request->input('quantity');

        // Convert datetime-local format to proper datetime for DB
        $orderDate = $request->input('order_date');
        if ($orderDate) {
            $order->order_date = date('Y-m-d H:i:s', strtotime($orderDate));
        }

        // Convert time format for show_date
        $showDate = $request->input('show_date');
        $order->show_date = $showDate ?: null; // allow empty

        $order->status = $request->input('status');

        $order->save(); // force saving all fields

        return redirect()->route('orders.index')->with('success', 'Order updated successfully.');
    }

    public function show($id)
    {
        $order = Order::with(['customer', 'movie'])->findOrFail($id);
        return view('orders.show', compact('order'));
    }


    public function destroy($id)
    {
        $order = Order::findOrFail($id);
        $order->delete();
        return redirect()->route('orders.index')->with('success', 'Order deleted successfully.');
    }
}