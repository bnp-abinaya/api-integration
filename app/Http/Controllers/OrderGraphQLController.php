<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class OrderGraphQLController extends Controller
{
    protected $store;
    protected $accessToken;

    public function __construct()
    {
        $this->store = env('SHOPIFY_YOODE_DEV_STORE'); // e.g., 'your-store.myshopify.com'
        $this->accessToken = env('SHOPIFY_YOODE_DEV_ACCESS_TOKEN');
    }

   public function getAllOrders(Request $request)
{
    $query = <<<'GRAPHQL'
    query {
        orders(first: 20) {
            edges {
                node {
                    id
                    name
                    createdAt
                    displayFulfillmentStatus
                    customer {
                        firstName
                        lastName
                        email
                    }
                }
            }
        }
    }
    GRAPHQL;

    $response = Http::withHeaders([
        'X-Shopify-Access-Token' => $this->accessToken,
        'Content-Type' => 'application/json',
    ])->post("https://{$this->store}/admin/api/2023-10/graphql.json", [
        'query' => $query
    ]);

    $data = $response->json();
    $orders = $data['data']['orders']['edges'] ?? [];

    // If AJAX request, return JSON
    if ($request->ajax()) {
        $statuses = [];
        foreach ($orders as $order) {
            $statuses[$order['node']['id']] = $order['node']['displayFulfillmentStatus'];
        }
        return response()->json($statuses);
    }

    // Otherwise, return full view
    return view('yoodedev.orders', compact('orders'));
}

public function getOrderById($id)
{
    $gid = "gid://shopify/Order/{$id}";

    $query = <<<GRAPHQL
    query {
      order(id: "{$gid}") {
        id
        name
        createdAt
        displayFulfillmentStatus
        totalPriceSet {
          shopMoney {
            amount
            currencyCode
          }
        }
        customer {
          firstName
          lastName
          email
        }
        lineItems(first: 10) {
          edges {
            node {
              id
              title
              quantity
              fulfillmentStatus
              originalUnitPriceSet {
                shopMoney {
                  amount
                  currencyCode
                }
              }
            }
          }
        }
        fulfillmentOrders(first: 10) {
          edges {
            node {
              id
              status
              lineItems(first: 10) {
                edges {
                  node {
                    id
                    lineItem {
                      id
                      title
                    }
                    remainingQuantity
                    totalQuantity
                  }
                }
              }
            }
          }
        }
      }
    }
    GRAPHQL;

    $response = Http::withHeaders([
        'X-Shopify-Access-Token' => $this->accessToken,
        'Content-Type' => 'application/json',
    ])->post("https://" . $this->store . "/admin/api/2023-10/graphql.json", [
        'query' => $query
    ]);

    $data = $response->json();
    $order = $data['data']['order'] ?? null;

    return view('yoodedev.orderDetails', compact('order'));
}


public function fulfillLineItem(Request $request, $id)
{
    $fulfillmentOrderId = $request->input('fulfillment_order_id');
    $lineItemId = $request->input('line_item_id');
    $quantity = $request->input('quantity');

    $mutation = <<<GRAPHQL
    mutation {
      fulfillmentCreateV2(fulfillment: {
        lineItemsByFulfillmentOrder: [
          {
            fulfillmentOrderId: "{$fulfillmentOrderId}"
            fulfillmentOrderLineItems: [
              {
                id: "{$lineItemId}"
                quantity: {$quantity}
              }
            ]
          }
        ]
      }) {
        fulfillment {
          id
        }
        userErrors {
          field
          message
        }
      }
    }
    GRAPHQL;

    $response = Http::withHeaders([
        'X-Shopify-Access-Token' => $this->accessToken,
        'Content-Type' => 'application/json',
    ])->post("https://" . $this->store . "/admin/api/2023-10/graphql.json", [
        'query' => $mutation
    ]);

    $result = $response->json();
    $errors = $result['data']['fulfillmentCreateV2']['userErrors'] ?? [];

    if (!empty($errors)) {
        return back()->with('error', 'Error: ' . $errors[0]['message']);
    }

    return back()->with('success', 'Line item fulfilled successfully.');
}

}
