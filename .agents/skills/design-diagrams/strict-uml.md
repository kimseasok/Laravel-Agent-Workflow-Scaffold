# Formal UML example

## Order submission

Proposed sequence for AC-1. A buyer submits an order and the shop returns either a receipt or a refusal. The shop must not issue a receipt on failure. This synthetic example uses PlantUML.

```plantuml
@startuml
actor Buyer
participant Shop
Buyer -> Shop: Submit order
alt Accepted
    Shop --> Buyer: Receipt
else Refused
    Shop --> Buyer: Explain refusal
end
@enduml
```
