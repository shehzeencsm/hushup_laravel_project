<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminController;
use App\Models\Product;
use App\Models\Order;



// Contact form API
Route::post('/api/contact', function (Request $request) {
    try {
        Log::info('Contact form submission received');

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'subject' => 'required|string|max:255',
            'message' => 'required|string'
        ]);

        // Save contact message to database
        $contact = App\Models\ContactMessage::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'subject' => $validated['subject'],
            'message' => $validated['message'],
            'status' => 'unread'
        ]);

        Log::info('Contact message saved with ID: ' . $contact->id);

        // Send email notification to admin
        try {
            Mail::raw(
                "New Contact Form Submission:\n\n" .
                    "Name: {$validated['name']}\n" .
                    "Email: {$validated['email']}\n" .
                    "Phone: {$validated['phone']}\n" .
                    "Subject: {$validated['subject']}\n" .
                    "Message: {$validated['message']}\n\n" .
                    "Time: " . now()->format('Y-m-d H:i:s'),
                function ($message) use ($validated) {
                    $message->to('hushup@gmail.com')
                        ->subject('New Contact Form: ' . $validated['subject'])
                        ->from('noreply@hushup.com', 'HUSHUP Website');
                }
            );
            Log::info('Notification email sent');
        } catch (\Exception $e) {
            \Log::error('Email sending failed: ' . $e->getMessage());
            // Continue even if email fails
        }

        return response()->json([
            'success' => true,
            'message' => 'Thank you for your message! We will contact you soon.'
        ]);
    } catch (\Exception $e) {
        Log::error('Contact form error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to send message: ' . $e->getMessage()
        ], 500);
    }
});


// Contact Messages APIs
Route::get('/api/contact-messages', function () {
    try {
        $messages = App\Models\ContactMessage::orderBy('created_at', 'desc')->get();

        return response()->json([
            'success' => true,
            'data' => $messages
        ]);
    } catch (\Exception $e) {
        Log::error('Get messages error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to load messages'
        ], 500);
    }
});

Route::put('/api/contact-messages/{id}/toggle-status', function ($id) {
    try {
        $message = App\Models\ContactMessage::find($id);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found'
            ], 404);
        }

        // Toggle status
        $message->status = $message->status === 'unread' ? 'read' : 'unread';
        $message->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated',
            'data' => $message
        ]);
    } catch (\Exception $e) {
        \Log::error('Toggle status error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to update status'
        ], 500);
    }
});

Route::delete('/api/contact-messages/{id}', function ($id) {
    try {
        $message = App\Models\ContactMessage::find($id);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found'
            ], 404);
        }

        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted'
        ]);
    } catch (\Exception $e) {
        Log::error('Delete message error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete message'
        ], 500);
    }
});

Route::post('/api/contact-messages/{id}/reply', function (Request $request, $id) {
    try {
        $message = App\Models\ContactMessage::find($id);

        if (!$message) {
            return response()->json([
                'success' => false,
                'message' => 'Message not found'
            ], 404);
        }

        $validated = $request->validate([
            'to' => 'required|email',
            'subject' => 'required|string',
            'message' => 'required|string'
        ]);

        // Send email reply
        Mail::raw($validated['message'], function ($mail) use ($validated) {
            $mail->to($validated['to'])
                ->subject('Re: ' . $validated['subject'])
                ->from('hushup@gmail.com', 'HUSHUP Support');
        });

        // Update message status
        $message->status = 'replied';
        $message->save();

        return response()->json([
            'success' => true,
            'message' => 'Reply sent successfully'
        ]);
    } catch (\Exception $e) {
        Log::error('Reply error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to send reply: ' . $e->getMessage()
        ], 500);
    }
});



// Main routes
Route::view('/', 'index');
Route::view('/products', 'products');
Route::view('/checkout', 'checkout');
Route::view('/admin/dashboard', 'dashboard');

// Simple API routes (temporary for testing)
Route::get('/api/products', function () {
    try {
        // Check if Product model exists
        if (!class_exists(Product::class)) {
            return response()->json([
                'success' => true,
                'data' => []
            ]);
        }

        $products = Product::all();

        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    } catch (\Exception $e) {
        // Return empty array for now
        return response()->json([
            'success' => true,
            'data' => [
                [
                    'id' => 1,
                    'name' => 'Sample Hijab',
                    'category' => 'hijab',
                    'description' => 'Premium quality hijab',
                    'price' => 29.99,
                    'stock' => 50,
                    'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
                ],
                [
                    'id' => 2,
                    'name' => 'Embroidered Abaya',
                    'category' => 'abaya',
                    'description' => 'Black abaya with gold embroidery',
                    'price' => 89.99,
                    'stock' => 30,
                    'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
                ]
            ]
        ]);
    }
});

Route::get('/api/products/{id}', function ($id) {
    try {
        $product = Product::find($id);

        if (!$product) {
            // Return sample product
            return response()->json([
                'success' => true,
                'data' => [
                    'id' => $id,
                    'name' => 'Sample Product ' . $id,
                    'category' => 'hijab',
                    'description' => 'This is a sample product',
                    'price' => 39.99,
                    'stock' => 20,
                    'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
                ]
            ]);
        }

        return response()->json([
            'success' => true,
            'data' => $product
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => true,
            'data' => [
                'id' => $id,
                'name' => 'Sample Product',
                'category' => 'hijab',
                'description' => 'Sample product description',
                'price' => 29.99,
                'stock' => 10,
                'image_url' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?ixlib=rb-4.0.3&auto=format&fit=crop&w=774&q=80'
            ]
        ]);
    }
});

// Admin routes
Route::get('/admin/stats', function () {
    return response()->json([
        'success' => true,
        'stats' => [
            'total_products' => 0,
            'total_orders' => 0,
            'total_revenue' => '0.00',
            'pending_orders' => 0
        ]
    ]);
});

Route::get('/admin/products', function () {
    try {
        $products = Product::all();
        return response()->json([
            'success' => true,
            'data' => $products
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }
});

Route::get('/admin/orders', function () {
    try {
        $orders = Order::all();
        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => true,
            'data' => []
        ]);
    }
});

// CSRF Token route
Route::get('/csrf-token', function () {
    return response()->json([
        'token' => csrf_token()
    ]);
});

// Products CRUD API
Route::post('/api/products', function (Request $request) {
    try {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image_url' => 'required|url'
        ]);

        $product = Product::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Product added successfully!',
            'data' => $product
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

Route::put('/api/products/{id}', function (Request $request, $id) {
    try {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0'
        ]);

        $product->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'data' => $product
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

Route::delete('/api/products/{id}', function ($id) {
    try {
        $product = Product::find($id);

        if (!$product) {
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully!'
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});


// Order placement API
Route::post('/api/orders', function (Request $request) {
    try {
        // Validate request
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'payment_method' => 'required|string|in:cod,card',
            'cart_items' => 'required|string',
            'total_amount' => 'required|numeric|min:0'
        ]);

        // Generate order number
        $orderNumber = 'HUSH' . date('Ymd') . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

        // Create order
        $order = Order::create([
            'order_number' => $orderNumber,
            'customer_name' => $validated['customer_name'],
            'customer_email' => $validated['customer_email'],
            'customer_phone' => $validated['customer_phone'],
            'customer_address' => $validated['customer_address'],
            'payment_method' => $validated['payment_method'],
            'cart_items' => $validated['cart_items'],
            'total_amount' => $validated['total_amount'],
            'order_status' => 'pending'
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order placed successfully!',
            'order_number' => $orderNumber,
            'order_id' => $order->id
        ]);
    } catch (\Exception $e) {
        Log::error('Order placement error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Failed to place order: ' . $e->getMessage()
        ], 500);
    }
});



// Edit Product - PUT
Route::put('/api/products/{id}', function (Request $request, $id) {
    try {
        Log::info('Updating product ID: ' . $id);
        Log::info('Request data: ', $request->all());

        $product = Product::find($id);

        if (!$product) {
            Log::error('Product not found: ' . $id);
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'price' => 'sometimes|numeric|min:0',
            'stock' => 'sometimes|integer|min:0'
        ]);

        Log::info('Validated data: ', $data);

        $product->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'data' => $product
        ]);
    } catch (\Exception $e) {
        Log::error('Update product error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});

// Delete Product - DELETE
Route::delete('/api/products/{id}', function ($id) {
    try {
        Log::info('Deleting product ID: ' . $id);

        $product = Product::find($id);

        if (!$product) {
            Log::error('Product not found: ' . $id);
            return response()->json([
                'success' => false,
                'message' => 'Product not found'
            ], 404);
        }

        $product->delete();

        Log::info('Product deleted successfully: ' . $id);

        return response()->json([
            'success' => true,
            'message' => 'Product deleted successfully!'
        ]);
    } catch (\Exception $e) {
        Log::error('Delete product error: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
});




// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::get('/products', [HomeController::class, 'products'])->name('products');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');

// Order routes
Route::post('/place-order', [OrderController::class, 'placeOrder'])->name('place.order');

// Admin routes
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/admin/stats', [AdminController::class, 'getStats'])->name('admin.stats');
Route::get('/admin/products', [AdminController::class, 'getProducts'])->name('admin.products');
Route::get('/admin/orders', [AdminController::class, 'getOrders'])->name('admin.orders');
