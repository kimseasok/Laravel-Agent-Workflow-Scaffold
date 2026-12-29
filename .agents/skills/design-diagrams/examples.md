# Visual modeling examples

These synthetic excerpts illustrate notation. Replace the names, IDs and decisions with evidence from the project. Only include triggered views. Flowcharts below illustrate concepts without claiming formal UML conformance.

## Use case

Proposed actor flowchart, US-1. A buyer may check out. Only a clerk can inspect payment failures. Record the denied buyer action in the permissions matrix.

```mermaid
flowchart LR
    Buyer --> Checkout
    Clerk --> Inspect
    subgraph Shop
        Checkout[Place order]
        Inspect[Inspect payment failure]
    end
```

## Activity

Proposed business flowchart, AC-1. Release the reservation on a definitive refusal. A timeout needs reconciliation before retry.

```mermaid
flowchart TD
    Reserve[Reserve stock] --> Pay{Payment outcome}
    Pay -->|Confirmed| Paid[Confirm order]
    Pay -->|Refused| Release[Release stock]
    Pay -->|Unknown| Reconcile[Check payment status]
    Reconcile --> Pay
```

## Class

Proposed domain model, AC-1. An order owns its payment attempts. At most one may succeed.

```mermaid
classDiagram
    Order "1" *-- "0..*" PaymentAttempt : owns
    class Order {
        +confirmPayment()
    }
    class PaymentAttempt {
        +recordOutcome()
    }
```

## Sequence

Proposed payment interaction, AC-1. Deduplicate confirmed events before queuing fulfillment. On timeout, look up the existing attempt before another charge.

```mermaid
sequenceDiagram
    participant Shop
    participant Provider
    participant Queue
    Shop->>Provider: Charge with attempt key
    alt Confirmed
        Provider-->>Shop: Confirmation
        Shop-)Queue: Fulfill once after commit
    else Timeout
        Shop->>Provider: Query by attempt key
    end
```

## State machine

Proposed payment states, AC-1. A confirmed payment cannot return to pending. Unknown results wait for a provider check.

```mermaid
stateDiagram-v2
    [*] --> Pending
    Pending --> Confirmed: success
    Pending --> Refused: decline
    Pending --> Unknown: timeout
    Unknown --> Confirmed: verified success
    Unknown --> Refused: verified decline
    Confirmed --> [*]
    Refused --> [*]
```

## Component

Proposed dependency flowchart, ADR-1. Checkout calls the public inventory and payment interfaces. Neither depends on Checkout.

```mermaid
flowchart LR
    Checkout -->|Reserve| Inventory
    Checkout -->|Charge| Payments
```

## ER

Proposed tenant-owned storage, ADR-1. Attempts reference orders within the same tenant. Restrict deletion of orders with attempts.

```mermaid
erDiagram
    ORDERS ||--o{ PAYMENT_ATTEMPTS : owns
    ORDERS {
        bigint tenant_id PK
        bigint id PK
    }
    PAYMENT_ATTEMPTS {
        bigint tenant_id PK,FK
        bigint id PK
        bigint order_id FK
    }
```

## Deployment

Proposed staging flowchart, ADR-2. The provider is outside the application boundary. Roll back the web and worker builds together while keeping queued jobs compatible.

```mermaid
flowchart LR
    subgraph Staging
        Web --> Queue
        Queue --> Worker
    end
    Web -->|TLS| Provider
```

## User flow

Proposed screen flowchart, US-1. Buyers can return to checkout with non-sensitive input preserved. Users without permission see a denial.

```mermaid
flowchart TD
    Cart --> Allowed{Can order}
    Allowed -->|Yes| Checkout
    Allowed -->|No| Denied
    Checkout -->|Approved| Receipt
    Checkout -->|Declined| Retry[Change payment method]
    Retry --> Checkout
```
