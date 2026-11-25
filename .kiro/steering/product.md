# Product: Store Sales and Inventory System

A Point-of-Sale (POS) and inventory management web application for a small store.

## Purpose

Provide store staff with tools to process sales transactions and manage inventory, while giving managers and owners visibility into stock levels and sales data.

## Actors

- **Store Personnel** — processes sales at the POS, views inventory
- **Manager** — manages products and inventory, views sales records
- **Owner** — full access including user management and all manager capabilities

## In-Scope Processes (current phase)

| Process | Description |
|---------|-------------|
| 1.0 | User Authentication & Access Control |
| 3.0 | Point-of-Sale / Sales Transaction |
| 4.0 | Inventory Management |
| 5.0 | Product Management |

## Out of Scope (do not build yet)

- Reports and analytics (Process 2.0)
- Past sales history views
- Supplier and purchase order management

## Key Features

- Session-based login with role enforcement (Personnel, Manager, Owner)
- POS cart: add/remove products, compute totals, process payment, print receipt
- Inventory: view stock levels, adjust quantities, low-stock alerts
- Product CRUD: add, edit, deactivate products with price and stock info
- User management (Owner only): create and manage staff accounts
