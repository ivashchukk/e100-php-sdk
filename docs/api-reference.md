# E100 API reference

This reference was prepared from E100 Public API documentation version 1.0.0, generated on 2026-03-23 and retrieved from <https://publicapi.e100.eu/> on 2026-07-23.

All endpoints except `/token` require the `access-token` header. JSON request bodies receive `Content-Type: application/json`; localized endpoints receive `Accept-Language`.

| API group | SDK method | HTTP endpoint | Result |
| --- | --- | --- | --- |
| Authentication | `authentication()->authenticate(AuthenticationRequest)` | `POST /token` | `AuthenticationResult` |
| Agents | `agents()->balance($clientCode)` | `GET /agents/:clientCode/balance` | `AgentBalance` |
| Agents | `agents()->transactions(AgentTransactionsRequest)` | `POST /agents/transactions` | `list<AgentTransaction>` |
| Agents | `agents()->limit($clientCode)` | `GET /agents/:clientCode/limit` | `AgentLimit` |
| Agents | `agents()->updateLimit($clientCode, UpdateAgentLimitRequest)` | `PUT /agents/:clientCode/limit` | `void` |
| Cards | `cards()->block(BlockCardRequest)` | `POST /cards/stop-lists/block` | `void` |
| Cards | `cards()->info($card, $language)` | `GET /cards/info/card/:card` | `CardInfo` |
| Stations | `stations()->brands()` | `GET /stations/brands` | `list<StationBrand>` |
| Stations | `stations()->categories($language)` | `GET /stations/categories` | `list<StationCategory>` |
| Stations | `stations()->details(StationDetailsRequest, $language)` | `POST /stations/details` | `StationDetailsPage` |
| Stations | `stations()->prices(StationPricesRequest)` | `POST /stations/prices?from=...` | `StationPriceCollection` |
| Transactions | `transactions()->search(TransactionSearchRequest)` | `POST /transactions` | `TransactionPage` |

## Documented constraints

- Agent transaction responses contain at most 5,000 rows. Continue with the final `rowVersion` from the previous response.
- Agent balance is documented at 100 requests per minute; get/set agent limit at 60 requests per minute.
- Station price requests accept 1–100 station IDs and an optional ISO 8601 `from` value.
- Transaction pages accept 1–2,000 rows. When both dates are provided, `to` must follow `from` and the range cannot exceed three months.
- Transaction and station localization supports `en`, `pl`, and `ru`. Card information additionally supports Spanish, Ukrainian, Lithuanian, and Turkish.

## Documentation discrepancies handled by the SDK

- Agent balance `currency` is declared as an integer but shown as an ISO currency string; the DTO uses `string`.
- Authentication numeric fields and several transaction IDs are shown as numeric strings; response hydration accepts both and exposes integers. The live API can return a null authentication tariff, which is exposed as `null`.
- Transaction identity, insertion time, card, ticket, excise, discount, address, brand, invoice, and related descriptive fields can be null despite stricter field tables; the corresponding DTO properties are nullable.
- Station details declares `brand_ids` as one integer while its example sends a list; the request DTO uses `list<int>`.
- Station prices return an object whose keys are station IDs rather than the declared fixed `uid_azs` field; `StationPriceCollection` preserves that mapping.
- Examples contain minor JSON syntax errors; the SDK always emits valid JSON.

The SDK deliberately does not invent a refresh endpoint, automatic pagination, automatic retries, or client-side throttling where the upstream documentation provides no safe contract.
