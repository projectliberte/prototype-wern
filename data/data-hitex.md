#### Walk-To-Earn (WERN)

#### System Development

#### Proposal

**OCTOBER 2025**

```
HITEX GLOBAL JOINT
STOCK COMPANY
```
**PROPOSAL BY:**

```
Contact Information:
hitexglobal.vn | web 3 @hitexglobal.vn
```

WERN System Development **02**

## Table Content

**System Design & Architect Document**

**Technical Solution Description 03**

**06**

**Work Breakdown Structure (WBS) 24**

**Project Schedule**

**Project Team**

**Project Delivery Checklist**

**Detailed Breakdown of Cost**

**Payment Terms**

**Assumptions**

**50**

**51**

**52**

**53**

**54**

**56**


**03**

###### I.TECHNICAL SOLUTION

###### DESCRIPTION WERN SYSTEM

```
This document provides an overview of the technical solution for the
WERN system – a Walk-to-Earn platform that integrates mobile,
blockchain, and backend technologies to deliver activity tracking, reward
conversion, and transparent digital economy management.
```
**1. INFRASTRUCTURE AND TECHNICAL FACILITIES**

```
The WERN system is deployed under a Hybrid Cloud model, combining a
Tier III-certified Data Center with ISO 9001 & 27001 certified cloud
infrastructure.
```
```
All servers are located in a physically secure environment with three-layer
access control, precision cooling, redundant UPS, surge protection,
monitored PDU, and FM- 200 fire suppression systems.
```
**2. SYSTEM ARCHITECTURE AND TECHNOLOGY**

**SOLUTION**

```
The WERN application architecture is built on a Microservice model to
ensure scalability, fault tolerance, and load balancing.
```
```
Users interact via mobile applications (iOS, Android), with all requests
processed through an API Gateway and core backend services.
```
```
The system connects to public blockchains to record rewards, activity data,
and digital asset management.
```
Main layers include:

- User Layer: Mobile app and Web portal.
- Access Layer: API Gateway, OAuth 2. 0 authentication, SSL/TLS encryption.
- Core Service Layer: Reward Engine, Step Tracker, User Profile, Wallet
Service.
- Blockchain Integration Layer: Smart Contract Connector, Token
Management.
- Data Layer: PostgreSQL cluster, Redis caching, centralized logging
system.

WERN System Development


**04**

```
The WERN system complies with ISO 9001 & 27001 and international
information security standards:
User data is encrypted both in storage and in transit (AES- 256 , HTTPS/TLS
1. 3 ).
Multi-layer firewalls: application-level and network-level.
Intrusion Detection and Prevention System (IDS/IPS) and DDoS protection.
Multi-factor authentication (MFA) and role-based access control (RBAC).
Centralized logging and real-time monitoring.
Regular penetration testing and vulnerability assessment.
```
**3. INFORMATION SECURITY AND DATA PROTECTION**

```
The system is designed for 24 / 7 operation with full backup and recovery
capabilities.
Database runs under a Primary-Replica (Active-Active) architecture.
Backup policy: Full backup weekly, differential daily, and transaction logs
hourly.
Data is retained for at least six months across three locations: primary site,
DR site, and cloud storage.
```
**4. BACKUP, DISASTER RECOVERY, AND DATA**

**RESTORATION**

**5. MONITORING, OPERATIONS, AND INTERNAL**

**CONTROL**

```
The WERN system is continuously monitored using DCIM tools and cloud
monitoring platforms.
Real-time performance tracking for API, applications, and databases.
Automated alert system (SMS/Email) for incident response.
Operation process follows ITIL framework with strict access control and
audit logging.
Monthly data recovery drills and periodic readiness assessments.
```
WERN System Development


**05**

**6. TECHNICAL STANDARDS AND COMPLIANCE**

```
The system design and operation follow the following standards and
regulations:
ANSI/TIA- 942 : Data Center design standard.
ISO 27001 : 2013 : Information Security Management.
ISO 9001 : 2015 : Quality Management System.
ITIL v 4 : IT Service Management Framework.
NFPA & ASHRAE: Fire safety and HVAC standards.
```
**7. NON-FUNCTIONAL REQUIREMENTS**

```
High Availability ( 99. 99 %).
Security (encryption, key management).
Latency < 100 ms for regular request
Eventually consistency across services.
Disaster recovery & backups.
End-to-end encryption for sensitive data, tokenization of financial data,
and secure key management systems
Caching layers must reduce database query time for frequent requests
by ≥ 70 %.
System uptime target: 99. 95 % annual availability.
Integration layer must implement circuit breaker + fallback mechanisms
for external API failures.
App must preserve unsynced step data locally during network loss and
automatically sync upon reconnect.
All sensitive data must be encrypted (AES- 256 at rest, TLS 1. 3 in transit).
Apply role-based access control (RBAC) for internal systems.
Maintain full audit logs (retention ≥ 1 year) for all data access events.
Compliance with GDPR, CCPA, and applicable regional privacy laws.
Fraud detection must flag abnormal reward or movement patterns
using ML-based anomaly detection.
Reward transactions must be atomic (ACID) to ensure consistency and
prevent duplication.
```
WERN System Development


**06**

```
Define consistent standards for how users, admins, and partners interact
with the WERN platform to ensure safety, fairness, and high-quality data
for rewards and impact.
```
###### II. SYSTEM DESIGN

###### & ARCHITECTURE DOCUMENT

**1. Usage Standards**

**Purpose**

```
Eligibility: One account per individual. Family accounts must use
dedicated child profiles.
Device integrity: Do not jailbreak/root devices or run step spoofing
tools. Fraud checks may suspend rewards.
Location and privacy: Share location only when using safety routing,
geofencing, or mission features; review OS permissions regularly.
Background activity: Allow background activity to enable accurate step
tracking and streaks.
Fair use: Do not simulate motion with vehicles, pets, or devices
attached to oscillating objects. WERN may invalidate suspicious
sessions.
Content policy: UGC (routes, comments) must avoid harassment, hate,
violence, and illegal content. Report unsafe areas responsibly.
```
**User Guidelines**

```
Least-privilege access: Assign roles by task. Rotate credentials and
enable MFA.
Data handling: Access only for operational need; use audit trails for
sensitive reads/writes.
Economy stewardship: Adjust reward rates, missions, and leaderboards
via change controls and rollout plans.
CSR transparency: Publish criteria for impact partners, verification
cadence, and reconciliation outcomes.
```
**Admin Guidelines**

WERN System Development


**07**

```
API & webhooks: Use signed requests, retries with backoff, and idempotency
keys.
Attribution: Provide campaign metadata for accurate conversion and
impact reporting.
Compliance: Adhere to GDPR/CCPA data handling and regional data
residency when required.
```
**Partner Guidelines (Brands/CSR)**

```
Emergency: Panic button triggers local emergency escalation and
designated contacts.
Safe routes: Only verified segments contribute to GlowToken multipliers.
Privacy: Default to minimal data collection; anonymize analytics; encrypt
sensitive data at rest and in transit.
```
**Safety & Security Standards**

```
Base earning: ≈ 10 Litties per 1 , 000 steps; dynamic rates may apply during
missions.
Special currencies: GlowTokens (safe routes),
EcoCoins/AquaDrops/GrainCoins (CSR), PlayCoins/SmileTokens (youth).
Abuse handling: On suspected fraud, flag session, reduce earnings, and
notify users with an appeal path.
```
**Reward & Economy Rules**

```
Fraud disputes: Submit device logs and activity details within 14 days.
Account issues: Use in-app support; response SLA: 2 business days.
```
**Appeals & Support**

```
Inclusive design: Support reduced motion, high-contrast, screen readers,
large tap targets.
Alternative activities: Recognize indoor walking and treadmill modes when
sensors allow.
```
**Accessibility**

```
Notice: Material changes to rewards or privacy are announced in-app and
via email ≥ 7 days before rollout.
A/B and phased rollout: Changes use feature flags with rollback plans.
```
**Versioning & Change Management**

WERN System Development


**08**

**2. Technical Stacks**

```
Framework: React Native (iOS/Android)
Native integrations: HealthKit (iOS), Google Fit + sensor APIs (Android)
App services: Location services, background processing, push notifications
State & network: Redux/RTK Query or React Query; REST, GraphQL
expansion planned
Performance: Battery-aware sampling, offline-first sync queues, local
aggregation
```
**Mobile (Client)**

```
Framework: React/Next.js
Auth: OAuth/OIDC via centralized Auth Service
API access: REST + GraphQL (read-heavy admin analytics)
```
**Web (Admin Portal)**

```
API Gateway: Node.js (Express/Nest) for routing, rate-limits, auth, request
signing
Protocol: HTTPS/JSON; Webhooks for partners; planned GraphQL gateway
for complex reads
Edge concerns: Throttling, schema validation, idempotency keys,
observability headers
```
**API & Edge**

```
Language/runtime: Node.js (TypeScript preferred)
Key services: Auth, Tracking, Rewards, Wallet, Gamification, Social,
Blockchain Gateway, Recommendation, Subscription, Parental Control,
Impact, Notification
Inter-service: REST/gRPC for sync calls; Kafka for events and async workflows
Data ownership: Each service owns its schema; shared-nothing via events
```
**Backend Services (Microservices)**

**Data Layer**

```
Operational DB: PostgreSQL (transactions)
Cache: Redis (sessions, rate limits, leaderboards, feeds)
Analytics/OLAP: ClickHouse or BigQuery (behavior analytics & ML features)
Search/Geo (optional): Elasticsearch/Opensearch; PostGIS for geo queries
```
WERN System Development


**09**

**2. Technical Stacks**

```
Recommendation service: Candidate generation from analytics store; re-
rankers
Use cases: Route/group/destination recommendations, churn risk, fraud
heuristics
```
```
Identity: External IdP (OAuth/OIDC, social login)
Payments: Stripe or regional gateways; subscriptions and purchases
Maps: Google Maps/Mapbox for geocoding and routing
Messaging: Push/Email/SMS providers
Blockchain: Web 3 via gateway for NFTs and digital stamps
```
```
AuthN/Z: OAuth/OIDC, MFA, scoped JWTs, service-to-service mTLS
Data protection: TLS in transit; encryption at rest; tokenization for financial
data
Privacy: GDPR/CCPA compliance, data minimization, regional residency
where required
Abuse & fraud: ML-based detection of spoofing; device attestation; session
risk scoring
Auditability: Comprehensive audit logs for sensitive operations
```
```
Packaging: Containers for all services; IaC for cloud resources
CI/CD: Lint, test, SCA, SAST; progressive delivery with feature flags
Observability: Centralized logs, metrics, traces; SLOs & error budgets
Scalability: Auto-scaling; stateless services; backpressure on event streams
Resilience: Circuit breakers, retries with jitter, idempotency, DLQs for Kafka
```
```
Domain-driven boundaries: Clear ownership per service
Event-first: Publish domain events; derive read models for performance
API consistency: Consistent error model and pagination across services
Backward compatibility: Versioned APIs and event schemas
```
WERN System Development


```
Component
```
```
Proposed
Technology Rationale
```
```
Runtime Node.js
```
```
Required by the project. High efficiency for I/O-
bound tasks, ideal for API services.
```
```
Language TypeScript
```
```
Improves code structure, maintainability, and
early error detection.
```
```
Framework NestJS (or Express.js)
```
```
NestJS provides a modular structure, simplifying
the build of a Microservices architecture.
```
```
Relational Database PostgreSQL
```
```
For transactional data (Wallet, Subscription) and
user data requiring high integrity (ACID).
```
```
NoSQL Database MongoDB
```
```
For flexible, unstructured data (e.g., content,
safety map reports).
```
```
Caching/High
Speed
```
```
Redis
```
```
For session storage, data caching, and real-time
Leaderboard/Streaks computation.
```
```
Tracking/Time-
Series Data
```
```
TimescaleDB (on
PostgreSQL) /
PostGIS
```
```
Optimized for storing and querying
location/movement data (Activity Tracking).
```
```
Asynchronous
Communication
```
```
Kafka / RabbitMQ
```
```
Handles heavy, decoupled tasks (e.g., Fraud
Check, Token Earning, NFT Minting Queue).
```
```
Blockchain
Integration
```
```
Web 3 .js / Ethers.js
```
```
Library for connecting with EVM-compatible
chains to mint NFT Badges and Digital Stamps.
```
```
Deployment
```
```
Docker & Kubernetes
(K 8 s)
```
```
Containerization and orchestration for
Microservices.
```
**10**

**2. Technical Stacks**

WERN System Development


**11**

```
Entity Description
```
Users Interact^ via^ the^ Mobile^ App^ (iOS/Android).^ Mobile^ devices^ send^ real-time
location/step data to the Activity Tracking Service.

Admins

```
Interact via the Admin Web Portal to manage users, content, economy, partners,
and CSR.
```
Blockchain

Network

```
A public Blockchain network (e.g., EVM-compatible chain) used for minting NFT
Badges and Digital Stamps.
```
AI/ML Service

```
A computational service that provides Recommendation logic (Groups, Routes,
Destinations). Often, a separate service (e.g., Python) is integrated via API.
```
External APIs

```
Map Providers (Google Maps/Mapbox), Payment Gateways (Stripe/VNPay), Social
Media APIs (for sharing).
```
Third-party
Verification

```
Third-party partners used to verify Impact Reports and CSR certifications.
```
**3. System Context**

WERN System Development


```
WERN (Walk/Move-to-Earn) - System Context
```
**WERN[s** (^) **yPstleamtf]orm
MobileApp**
iOS/Andraoniddraepwpafordrstracking
**AdminWebPortal**
mWaenbaagpepufsoerras,dcmoinntsetnot,
economy,CSR
**APIGateway**
UnifiedAPIfrontdoor
**WERNBackend**
NodeJSmicroservices
**Users**
WalkAeprps(uiOsiSn/gAtnhderoMido)bile
**Admins**
OperfaotergAodvmerinnaWnecebP&ortal
operations
**CSRPartner**
Receivesrdeopnoarttiinongs/impact
**BlockchainNetworks**
MintNFTBSatadmgepss&Digital
**IdentityProvider**
3 rd-partylOoAgiunth/social
**PaymentProvider**
Subscripotino-nrabmillping&fiat
**Push/Email/SMS**
Notifications&messaging
**MapProviders**
GoogegloecModaipnsg/M&arpobuotexsfor
**AI/MLService**
Rreocuotmesm,denesdatintiaotniosn:gsr(oeu.gp.s,,
Pythonsvc)
**SocialMediaAPIs**
Coinntteegntrasthioanrisng
**VTheririfdi-cpaatriotyn**
rePpaortrntser&svCeSrRifcyienrgtiifimcaptaiocnts
**Trraecwksarsdtes,psso,cviiealw,s
missions
coMnatenantg,epuasretnrser,s,
CSR
Imdpoancattidoantsa,
reconciliation
HTTPS/JSON HTTPS/JSON
miRcorousteersvtioces
Pub(liRsEhSeTs//gcRoPnsCu)mes
events(Kafka)
Mint/tratnoksfeenrsNFTs& Authenticateusers Subpsucrrciphatisoenss& Sendnotifications recomgmReeoonuddtaaettiaons& grRoqeuucpeorsmi,edmsee(snrtoidnuaattetiioson,ns) Sahachreiecvoenmteenntts& Sufbomrivteirmifpicaacttidonata
L** ▯ **egen** pe **d** rson
▯▯seyxsteternmal system
▯system boundary
High-level system and external actors
**12
WERN (Walk/Move-to-Earn) Chart: Link**
WERN System Development


**13**

```
Users: Individuals using the mobile app (iOS/Android) to track steps, earn
rewards, and participate in social and impact features.
Admins: Operations and governance personnel using the Admin Web Portal
to manage users, content, reward economy, and CSR programs.
CSR Partners: Organizations receiving donations and impact reporting data
from the platform.
```
**Primary People (Actors)**

```
Mobile App: iOS/Android application for tracking steps, viewing rewards,
missions, safe routes, and social features.
Admin Web Portal: Web application for administrators to manage platform
configuration, users, content, and CSR integrations.
API Gateway: Unified API entry point that authenticates, authorizes, throttles,
and routes requests to backend services; also exposes webhooks.
WERN Backend: Set of microservices (Auth, Tracking, Rewards, Wallet,
Gamification, Social, Recommendation, Subscription, Parental Control,
Impact, Notification, Blockchain Gateway).
```
**Software Systems (Internal)**

```
Identity Provider: OAuth/OIDC providers for user authentication and social
login.
Payment Provider: Gateways for subscriptions and purchases.
Push/Email/SMS Provider: Messaging platforms used to deliver notifications.
Map Providers: Google Maps/Mapbox used for geocoding, routing, and safe
route context.
AI/ML Service: Recommendation capabilities for routes, groups, and
destinations.
Blockchain Networks: Minting and transferring NFT badges and digital
stamps.
Social Media APIs: Sharing of achievements and content to external social
platforms.
Third-party Verification: Partners that verify CSR impact data and
certifications.
```
**External Systems (Dependencies)**

**3. System Context**

WERN System Development


**14**

```
Users use the Mobile App to track steps, view rewards, progress missions, and
engage socially.
Admins use the Admin Web Portal to manage users, content, reward rules,
and CSR programs.
The Mobile App and Admin Web Portal communicate with the API Gateway
over HTTPS/JSON.
The API Gateway authenticates and routes requests to the WERN Backend
microservices and publishes/consumes domain events.
The WERN Backend integrates with:
```
+ Identity Provider for authentication and authorization.

+ Payment Provider for subscription billing and purchases.

+ Push/Email/SMS Provider for user notifications.

+ Map Providers for geocoding and routing data.

+ AI/ML Service for recommendations (routes, groups, destinations).

+ Blockchain Networks for NFT badge and digital stamp operations.

+ Social Media APIs for content sharing.

+ Third-party Verification for CSR impact validation.

```
CSR Partners receive impact data and donation reconciliation outputs from
the WERN Backend.
```
**Relationships**

```
Security & Privacy: OAuth/OIDC, MFA, encryption in transit and at rest,
GDPR/CCPA compliance.
Scalability: Cloud-native, auto-scaling microservices and event-driven
workflows.
Reliability: Idempotent APIs, retries, DLQs, and comprehensive observability.
Performance: Battery-efficient step tracking, low-latency reads via caches,
and async processing.
```
**Quality Attributes and Constraints**

**3. System Context**

```
WERN is a purpose-driven, mobile-first platform where users’ walking activity
flows through the Mobile App and API Gateway to a microservices backend,
which in turn coordinates rewards, wallets, social features, and CSR impact
while integrating with identity, payments, maps, messaging, AI/ML, blockchain,
social media, and verification providers.
```
**Context Summary**

WERN System Development


**WERN Containers: Link**

WERN Development Proposal^15


**16**

```
This document describes the microservices, their core responsibilities, data
ownership, and key APIs/events.
```
**Backend Services Overview**

```
Programming model: Node.js (TypeScript), REST/gRPC, Kafka events
Observability: Structured logging, metrics, traces; correlation IDs
Security: OAuth/OIDC, JWT, mTLS between services
Data: Each service owns its schema in PostgreSQL; Redis for hot data
```
**Cross-cutting Concerns**

```
a) Auth Service
Responsibilities: Accounts, OAuth/OIDC, MFA, session management,
JWT issuance
Data: Users, credentials metadata, sessions
APIs: /auth/signup, /auth/login, /auth/token, /auth/mfa
Events: user.created, user.mfa.enabled
```
**Services**

**4. Backend Service**

```
b) Tracking Service
Responsibilities: Ingest steps/locations, device attestation, anti-fraud
Data: Activity sessions, step aggregates, geo-traces
APIs: /tracking/ingest, /tracking/session, /tracking/attest
Events: activity.recorded, activity.flagged
```
```
c) Rewards Service
Responsibilities: Earnings rules for Litties and special currencies
Data: Rulesets, earnings ledger, multipliers
APIs: /rewards/estimate, /rewards/claim
Events: reward.earned, reward.adjusted
```
```
d) Wallet Service
Responsibilities: Balances, transfers, escrow
Data: Wallets, transactions, holds
APIs: /wallet/balance, /wallet/transfer
Events: wallet.debited, wallet.credited
```
WERN System Development


**17**

```
e) Gamification Service
Responsibilities: Streaks, leaderboards, missions, badges
Data: Streak states, leaderboard snapshots, mission progress
APIs: /gamify/leaderboard, /gamify/missions
Events: mission.started, mission.completed, badge.awarded
```
**4. Backend Service**

```
f) Social Service
Responsibilities: User-generated content, comments, safe routes
moderation
Data: Posts, comments, route segments, votes
APIs: /social/feed, /social/route
Events: ugc.created, route.verified
```
```
g) Blockchain Gateway
Responsibilities: NFT badges and digital stamps mint/transfer
Data: On-chain refs, mint jobs, provenance
APIs: /chain/mint, /chain/transfer
Events: nft.minted, nft.transferred
```
```
h) Recommendation Service
Responsibilities: Groups, routes, destinations recommendations
Data: Feature store, candidate sets
APIs: /reco/routes, /reco/groups
Events: reco.model.updated
```
```
i) Subscription Service
Responsibilities: Premium memberships, paywalls, entitlements
Data: Plans, subscriptions, invoices
APIs: /subs/checkout, /subs/webhook
Events: subscription.renewed, payment.failed
```
```
j) Parental Control Service
Responsibilities: Child accounts, geofencing, guardianship
Data: Guardianship links, fences, policies
APIs: /parental/child, /parental/fence
Events: fence.breached, child.activity.summary
```
WERN System Development


**18**

```
k) Impact Service
Responsibilities: Donations, CSR reporting, impact verification
Data: Pledges, disbursements, impact reports
APIs: /impact/pledge, /impact/report
Events: impact.recorded, impact.verified
```
**4. Backend Service**

```
l) Notification Service
Responsibilities: Push/Email/SMS orchestration
Data: Templates, preferences, outbox
APIs: /notify/send, /notify/batch
Events: notification.sent, notification.failed
```
```
PostgreSQL per service; Redis for cache; Kafka as event bus; OLAP
(ClickHouse/BigQuery) for analytics
```
JSON, RFC 7807 error schema, cursor pagination, idempotency keys for

mutating

WERN System Development


```
Service Name Key Responsibilities Data Store
```
```
User & Auth
Service
```
```
Login/SSO, User Profile Management, Privacy Settings,
Referral System. PostgreSQL
```
```
Activity Tracking
Service
```
```
Real-time step/GPS data ingestion and processing.
Implements fraud prevention logic.
```
```
TimescaleDB/Pos
tGIS
```
```
Token & Wallet
Service
```
```
Ledger and balance management for all token types
(SunCoins, StarCoins, etc.). Transaction history. Token
earninglogic
```
```
PostgreSQL
(ACID)
```
```
Gamification
Service
```
```
Real-time Leaderboard calculation. Streak tracking, Badge
collection logic.
```
```
Redis
(Leaderboard) &
PostgreSQL
Content &
Discovery Service
```
```
CRUD Management for Missions, Events, Destinations, and
Storytelling content.
```
```
PostgreSQL
```
```
Community &
Safety Service
```
```
Walking Groups CRUD, Management of Dynamic Safety
Map data, Panic Button logic, Mentorship system.
```
```
MongoDB
```
```
AI/Recommendati
on Service
```
```
Provides APIs for destination, route, group, and brand
recommendations.
```
```
External/Internal
ML Model
```
```
Blockchain
Gateway Service
```
```
Communication with the Blockchain. Manages the Minting
Queue for NFT Badges and Digital Stamps.
```
```
PostgreSQL
(Queue Status)
```
```
Payment &
Subscription
Service
```
```
Premium Membership lifecycle (CRUD). Payment
processing and gateway integration.
```
```
PostgreSQL
```
```
Impact & CSR
Service
```
```
Token conversion/donation logic. CSR project management
and impact reporting.
```
```
PostgreSQL
```
```
Notification
Service
```
```
Management of Push, Email, and In-App notifications,
including Geo-fencing alerts.
```
```
Kafka
(Asynchronous)
```
```
Admin Service
```
```
Provides APIs for the Admin Portal to manage the entire
system (User, Economy Config, Partners).
```
```
PostgreSQL
```
**19**

**4. Backend Service**

WERN System Development


**20**

**5. 5. System Model**

```
Identity & Access: Users, roles, authentication, MFA, sessions.
Activity & Integrity: Activity sessions, step ingestion, device
attestation, fraud detection.
Rewards & Economy: Reward rules, earnings, special currencies
(GlowTokens, EcoCoins, AquaDrops, GrainCoins, PlayCoins,
SmileTokens).
Wallet & Settlement: Balances, transfers, holds, escrow, ledgers.
Gamification: Streaks, leaderboards, missions, badges.
Social & Safety: UGC, comments, safe routes verification and
scoring.
Subscriptions & Entitlements: Plans, billing state, feature access.
Impact & CSR: Pledges, disbursements, impact reports, verification.
Notifications: Templates, preferences, outbox dispatch.
Blockchain Gateway: NFT badges/stamps lifecycle and
provenance.
Recommendations: Route/group/destination suggestions and
model lifecycle.
```
**Bounded Contexts**

WERN System Development


**21**

**02**

**Core Aggregates and Entities**

**Relationships (high level)**

**5. 5. System Model**

```
User: id, profile, roles, preferences, guardian links.
Device: id, platform, attestation status, audit fingerprints.
ActivitySession: id, userId, deviceId, start/end, step counts, geo
trace hash, integrity flags.
RewardRule: id, currency, baseRate, multipliers, eligibility
conditions, validity windows.
Earning: id, userId, sessionId, currency, amount, reason, status.
Wallet: id, userId, balances per currency, holds; immutable
Transaction entries (id, type, amount, ref).
Mission: id, goal type (steps/distance/safe-routes), progress,
rewards, expiry.
Leaderboard: id, scope (global/region/age), period (daily/weekly),
entries.
SafeRoute: id, segments, verification evidence, safety score,
region.
Badge (NFT): id, type, metadata, ownerId, chainRef.
Subscription: id, planId, status, period, entitlement set.
ImpactPledge: id, partnerId, pledge amount, disbursements,
proof links.
Notification: id, template, channel, recipient, payload, status.
```
```
User owns Wallet(s) and Subscriptions; links one or more Devices.
ActivitySession belongs to User and Device; contributes to
Missions and Leaderboards; may map to SafeRoute segments.
RewardRule determines Earning, which credits Wallet via
immutable Transactions.
Mission completion can result in Badge mint and social share.
ImpactPledge is funded indirectly by conversions from Earnings.
```
WERN System Development


**22**

**02**

**Key Workflows**

**Invariants & Business Rules**

**5. 5. System Model**

```
Walk to Earn: Device captures steps → ActivitySession recorded
(activity.recorded) → Rewards compute Earning → Wallet credit
(wallet.credited) → Notification dispatched.
Safe Route Bonus: Route verified (route.verified) → RewardRule
applies GlowToken multiplier → Earning issued → Optional Badge
mint → User notified.
Mission Completion: Progress accrues via ActivitySession →
mission.completed emitted → Leaderboard update → Badge
awarded → Social share available.
Subscription Renewal: Payment webhook updates Subscription
→ subscription.renewed → Entitlements refreshed → Feature flags
applied.
Impact Reporting: Conversion aggregates → ImpactPledge
disbursement → impact.recorded → Third-party verification
updated.
```
```
Transactions are immutable and balance is derived by summing
transactions.
Earning must reference a valid ActivitySession and applicable
RewardRule at creation time.
Fraud flags on ActivitySession reduce or nullify Earning; appeals
can reverse adjustments.
Only verified SafeRoute segments are eligible for GlowToken
multipliers.
Badge minting requires mission completion or defined criteria;
duplicate mints are prevented by idempotency.
Leaderboards use fixed windows; late-arriving events update only
if within window + grace.
```
WERN System Development


**23**

**02**

**Anti-Fraud & Integrity**

**Privacy & Security Considerations**

**5. 5. System Model**

```
Device attestation (e.g., SafetyNet/DeviceCheck); detection of
improbable speed/acceleration patterns.
Session risk scoring; thresholds trigger activity.flagged and
human-in-the-loop review for edge cases.
```
```
Minimize PII in events; use opaque identifiers.
Encrypt sensitive fields at rest; apply data retention policies per
regulation.
```
**Extensibility Notes**

```
New currencies added by appending RewardRule rows and
feature flags; services remain decoupled via events.
New mission types added with type-safe schemas and
backwards-compatible readers.
```
WERN System Development


**By Milestone Work package Total (days)**

```
Milestone 1 Core gamification system & core social network 1125. 9
```
```
Milestone 2
```
```
Upgraded gamification system & upgraded
social network
```
```
824. 3
```
```
Milestone 3 Brand & Partnership Exploration 697. 8
```
```
Milestone 4 Corporate & Corporate Social Responsibility 269. 1
```
```
Milestone 5 AI Recommendation Integration 228. 9
```
**24**

##### Work Breakdown Structure

**WERN WBS: Link**

WERN System Development


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total Release^ plan
```
Common

```
Authenticatio
n/Authorizatio
n
```
```
SSO/Account 0. 5 0. 5 1. 0 1. 0 0. 0 0. 8 0. 4 4. 1 Milestone 1
```
```
Wallet
```
```
EVM chain
supported wallet
connection for
NFT
```
```
1. 5 0. 5 2. 0 2. 0 2. 0 2. 0 1. 0 11. 0 Milestone 1
```
```
Payment
```
```
Integrate 3 rd
payment system^0.^00.^05.^012.^04.^05.^32.^628.^9 Milestone^2
```
```
Notification Notification 2. 5 1. 0 4. 5 15. 0 0. 0 5. 8 2. 9 31. 6 Milestone 1
```
```
Settings
```
```
Multilanguages 0. 5 0. 5 10. 0 1. 0 0. 0 3. 0 1. 5 16. 5 Milestone 1
```
```
Notification
settings
```
```
0. 5 0. 5 5. 0 4. 5 0. 0 2. 6 1. 3 14. 4 Milestone 1
```
```
Privacy settings:-
Location sharing-
Visibility
```
```
2. 5 1. 0 7. 5 5. 5 0. 0 4. 1 2. 1 22. 7 Milestone 1
```
```
User Support
```
```
Access a
Frequently Asked
Questions (FAQ)
section.
```
```
2. 0 0. 5 5. 0 1. 0 0. 0 2. 1 1. 1 11. 7 Milestone 1
```
```
Submit support
tickets to
administrators.
```
```
1. 5 3. 0 5. 0 7. 5 0. 0 4. 3 2. 1 23. 4 Milestone 2
```
**25**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total Release^ plan
```
```
Account
```
```
Personal
Account
Management
```
```
CRUD personal
profile information
(avatar, name,
etc.).
```
```
2. 5 1. 5 4. 5 8. 5 0. 0 4. 3 2. 1 23. 4 Milestone 1
```
```
Select user type
upon login
(resident, tourist,
woman, etc.).
```
```
1. 0 0. 5 3. 0 2. 0 0. 0 1. 6 0. 8 8. 9 Milestone 1
```
Core &

Earning

```
Activity
Tracking
```
```
Real-time step
tracking and
counting.
```
```
2. 0 1. 0 10. 0 8. 5 0. 0 5. 4 2. 7 29. 6 Milestone 1
```
```
Map integration to
record walking
routes.
```
```
1. 0 0. 5 8. 5 6. 0 0. 0 4. 0 2. 0 22. 0 Milestone 1
```
```
Fraud prevention
system to ensure
accuracy.
```
```
7. 0 0. 0 2. 0 16. 0 20. 0 11. 3 5. 6 61. 9 Milestone 2
```
```
Multi-Tiered
Currency
System
```
```
SunCoins: Earned
through morning
walking activities.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 1
```
```
StarCoins: Earned
through evening
and night walks.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 1
```
```
PacePoints:
Reward speed and
intensity
improvements
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 1
```
**26**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total Release^ plan
```
Core &

Earning

```
Multi-Tiered
Currency
System
```
```
Litties: Basic unit,
earned per 1 , 000
steps and/or
interacting with
Brands
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
HealthTokens:
Recognize
sustained activity
patterns and
health milestones.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
EcoCoins: Earned
through
environmental
challenges (e.g.,
walking to work).
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
AquaDrops:
Accumulated via
water-themed
challenges,
redeemable for
clean water
project donations.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
GrainCoins:
Support food
security
initiatives.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
**27**


```
Module Feature Sub-Feature Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Core &

Earning

```
Multi-Tiered
Currency
System
```
```
GlowToken:
Rewards for using
safe routes and
participating in
the safety
community.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
BloomCoins:
Celebrate personal
growth milestones
and community
engagement.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
PlayCoins
(Children Mode):
Earned through
basic walking, with
bonuses for
family/group
walks.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
SmileTokens:
Reward positive
community
interactions and
completing
educational
content.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
**28**


```
Module Feature Sub-Feature Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Core &

Earning

```
Multi-Tiered
Currency
System
```
```
HeroSteps:
Recognize
exceptional
achievements and
major community
contributions.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
StoryCoins: Earned
by engaging with
educational
content/narratives
.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
SheMiles (For
Women):
Recognize group
activities and
social walking
events for women.
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
HarmonyPoints:
Reward work-life
balance
achievements
(e.g., taking
walking breaks at
work).
```
```
1. 0 0. 5 2. 0 3. 0 5. 0 2. 9 1. 4 15. 8 Milestone 2
```
**29**


```
Module Feature Sub-Feature Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release
plan
```
Core &

Earning

```
Wallet
```
```
View balances for
all token types.
```
```
0. 2 0. 0 1. 5 1. 5 0. 5 0. 9 0. 5 5. 1 Milestone 1
```
```
View transaction
history (earned
and spent).
```
```
0. 5 0. 5 2. 0 5. 5 3. 0 2. 9 1. 4 15. 8 Milestone 1
```
Gamification Leaderboard

```
View leaderboards
by: Time
(day/week/month)
, Community,
Region,
Demographics,
etc.
```
```
2. 0 1. 0 3. 0 6. 5 0. 0 3. 1 1. 6 17. 2 Milestone 1
```
```
View leaderboards
by: Time
(day/week/month)
, Community,
Region,
Demographics,
etc.
```
```
1. 0 0. 0 1. 0 5. 5 0. 0 1. 9 0. 9 10. 3 Milestone 1
```
```
Track personal
achievement
streaks (streak
counters).
```
```
0. 2 0. 4 1. 0 0. 5 0. 0 0. 5 0. 3 2. 9 Milestone 1
```
**30**


```
Module Feature Sub-Feature Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release
plan
```
Gamification

```
Referral
system
```
```
Invite friends to
join.
```
```
0. 1 0. 0 2. 0 3. 0 0. 0 1. 3 0. 6 7. 0 Milestone 1
```
```
Referral rewards
system
(Points/Tokens)
```
```
1. 5 1. 0 3. 5 8. 5 0. 0 3. 6 1. 8 19. 9 Milestone 1
```
```
Badge
System
```
```
Collect badges
based on activity
patterns,
community
leadership, and
special
achievements.
```
```
2. 5 5. 0 3. 0 4. 5 0. 0 3. 8 1. 9 20. 6 Milestone 2
```
```
Badge NFT minting 1. 0 0. 5 2. 5 1. 5 2. 5 2. 0 1. 0 11. 0 Milestone 2
```
**31**


```
Module Feature Sub-Feature Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release
plan
```
Gamification

```
Passport &
Certification
System
```
```
View geofencing
location
```
```
2. 0 0. 5 4. 5 3. 5 0. 0 2. 6 1. 3 14. 4 Milestone 3
```
```
Collect digital
"stamps" based on
visited countries.
```
```
0. 5 2. 5 3. 0 2. 5 0. 0 2. 1 1. 1 11. 7 Milestone 3
```
```
Collect digital
"stamps" based on
explored cities.
```
```
0. 5 2. 5 2. 0 1. 5 0. 0 1. 6 0. 8 8. 9 Milestone 3
```
```
Photographic
evidence
(checking-in with
image)
```
```
0. 5 0. 5 3. 5 2. 5 0. 0 1. 8 0. 9 9. 6 Milestone 3
```
**32**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total
```
```
Release
plan
```
Discovery &

Engagement

```
Destination
Management
```
```
View a list of
recommended
destinations.
```
```
2. 0 0. 5 2. 0 6. 5 0. 0 2. 8 1. 4 15. 1 Milestone 2
```
```
Access
educational and
cultural content
related to
destinations.
```
```
1. 5 1. 0 5. 5 3. 5 0. 0 2. 9 1. 4 15. 8 Milestone 2
```
```
Receive
destination-
specific rewards
upon check-in.
```
```
1. 0 2. 5 2. 0 3. 0 0. 0 2. 1 1. 1 11. 7 Milestone 2
```
```
Event
Discovery
```
```
Participate in
event-based
missions (e.g.,
evening walking
challenges during
Ramadan).
```
```
1. 0 0. 5 3. 0 2. 0 0. 0 1. 6 0. 8 8. 9 Milestone 3
```
```
Receive reward
multipliers during
special events.
```
```
0. 5 0. 0 1. 5 2. 5 0. 0 1. 1 0. 6 6. 2 Milestone 3
```
**33**


```
Module Feature Sub-Feature
```
```
Requireme
nt Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total
```
```
Release
plan
```
Discovery &

Engagement

```
Destination
Management
```
```
Receive
recommendations
for safe and
interesting walking
routes.
```
```
5. 0 0. 0 2. 0 6. 5 5. 0 4. 6 2. 3 25. 4 Milestone 3
```
```
View safety ratings
for routes (based on
lighting, traffic, etc.).
```
```
5. 0 0. 0 2. 0 4. 5 5. 0 4. 1 2. 1 22. 7 Milestone 2
```
```
Engage with the
storytelling module
to learn about
health and the
environment when
walking.
```
```
4. 5 0. 0 6. 5 3. 0 0. 0 3. 5 1. 8 19. 3 Milestone 3
```
Community &

Safety

```
Safety
Communities
Framework
```
```
Flag/report unsafe
locations or areas
on the map.
```
```
1. 0 0. 5 4. 0 5. 0 0. 0 2. 6 1. 3 14. 4 Milestone 1
```
```
View a "Dynamic
Safety Map" updated
with community-
sourced data.
```
```
0. 5 1. 0 6. 5 2. 5 2. 0 3. 1 1. 6 17. 2 Milestone 1
```
```
Activate a "Panic
Button" to:
Automatically share
location, Notify pre-
configured
emergency contacts
```
```
0. 5 0. 2 2. 0 2. 0 0. 0 1. 2 0. 6 6. 5 Milestone 1
```
**34**


```
Module Feature Sub-Feature
```
```
Requireme
nt Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total
```
```
Release
plan
```
Community &

Safety

```
Safety
Communities
Framework
```
```
Share real-time
location with trusted
contacts.
```
```
0. 5 0. 2 1. 0 4. 5 0. 0 1. 6 0. 8 8. 5 Milestone 1
```
```
Automatic check-in
feature for solo
activities.
```
```
0. 5 0. 0 3. 0 3. 5 0. 0 1. 8 0. 9 9. 6 Milestone 3
```
Social

Network

```
Friends
```
```
Friend list 1. 0 0. 5 4. 0 10. 0 0. 0 3. 9 1. 9 21. 3 Milestone 1
```
```
Add/Remove/Block
friends
```
```
1. 0 0. 5 4. 0 8. 0 0. 0 3. 4 1. 7 18. 6 Milestone 1
```
```
Personal
profile
```
```
Update personal
profile
```
```
1. 0 1. 0 5. 0 8. 0 0. 0 3. 8 1. 9 20. 6 Milestone 1
```
```
View friends' profiles 1. 0 2. 0 10. 0 6. 5 0. 0 4. 9 2. 4 26. 8 Milestone 1
```
```
Social Feeds
view
```
```
View user post
list/detail
```
```
5. 0 2. 0 15. 0 25. 0 0. 0 11. 8 5. 9 64. 6 Milestone 1
```
**35**


```
Module Feature Sub-Feature Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Social
Network

```
Post
```
```
Create post 1. 0 0. 5 10. 0 20. 0 0. 0 7. 9 3. 9 43. 3 Milestone 1
```
```
Manage post 1. 0 0. 5 5. 0 6. 5 0. 0 3. 3 1. 6 17. 9 Milestone 1
```
```
View post detail 0. 5 0. 5 7. 0 8. 5 0. 0 4. 1 2. 1 22. 7 Milestone 1
```
```
Like/Share/Commen
t
```
```
1. 0 1. 0 9. 5 8. 0 0. 0 4. 9 2. 4 26. 8 Milestone 1
```
```
Report post 0. 5 0. 5 1. 0 6. 5 0. 0 2. 1 1. 1 11. 7 Milestone 1
```
```
Community
```
```
Create community 2. 0 1. 0 7. 5 15. 0 0. 0 6. 4 3. 2 35. 1 Milestone 2
```
```
View suggested
community
```
```
1. 0 1. 0 4. 0 8. 0 3. 5 1. 8 19. 3 Milestone 2
```
```
Update community
setting
```
```
0. 5 0. 5 5. 5 8. 5 0. 0 3. 8 1. 9 20. 6 Milestone 2
```
```
Add/Remove user
from community^0.^50.^54.^58.^00.^03.^41.^718.^6 Milestone^2
```
```
Join/Leave
community
```
```
0. 5 0. 5 4. 5 13. 5 0. 0 4. 8 2. 4 26. 1 Milestone 2
```
### WBS - USER

**36**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total
```
```
Release
plan
```
Social
Network

```
Walking
groups
```
```
Create walking
groups
```
```
2. 0 2. 0 7. 0 12. 0 0. 0 5. 8 2. 9 31. 6 Milestone 2
```
```
Join or leave a
groups
```
```
0. 5 0. 5 4. 0 9. 0 0. 0 3. 5 1. 8 19. 3 Milestone 2
```
```
View list faciliated
groupGroup
faciliating based on
location, schedule
compatibility, and
safety preferences.
```
```
1. 0 1. 0 4. 5 9. 5 0. 0 4. 0 2. 0 22. 0 Milestone 2
```
```
View group's
member's
information
```
```
1. 0 0. 5 5. 0 3. 0 0. 0 2. 4 1. 2 13. 1 Milestone 2
```
```
Mentorship
```
```
Register as a mentor 1. 0 0. 5 2. 0 6. 5 0. 0 2. 5 1. 3 13. 8 Milestone 3
```
```
Rating mentors 0. 5 0. 5 2. 0 4. 5 0. 0 1. 9 0. 9 10. 3 Milestone 3
```
```
Chat
```
```
Chat box for
individuals- Chat and
images only
```
```
1. 0 2. 0 10. 0 20. 0 0. 0 8. 3 4. 1 45. 4 Milestone 1
```
```
Group chat:- Walking
groups- Communities^1.^01.^58.^015.^00.^06.^43.^235.^1 Milestone^1
```
```
Chat list 1. 0 1. 0 6. 0 8. 5 0. 0 4. 1 2. 1 22. 7 Milestone 1
```
```
Manage chat list 0. 5 0. 5 4. 0 6. 0 0. 0 2. 8 1. 4 15. 1 Milestone 1
```
### WBS - USER

**37**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Social
Network

```
Submit
Appeal
```
```
Submit Appeal when
banned^1.^01.^04.^04.^50.^02.^61.^314.^4 Milestone^2
```
```
Follow up the appeal 0. 5 0. 5 2. 0 4. 0 0. 0 1. 8 0. 9 9. 6 Milestone 2
```
```
Family
Management
```
```
Add/remove family
members.
```
```
1. 0 1. 0 6. 5 9. 0 0. 0 4. 4 2. 2 24. 1 Milestone 3
```
```
Join or leave a family
group.^0.^50.^56.^06.^00.^03.^31.^617.^9 Milestone^3
```
```
Share activities and
progress with family
members.
```
```
1. 0 1. 0 4. 5 7. 5 0. 0 3. 5 1. 8 19. 3 Milestone 3
```
```
Parental
Controls
```
```
Child Mode 2. 0 1. 0 4. 0 5. 0 0. 0 3. 0 1. 5 16. 5 Milestone 3
```
```
Manage the child's
information.
```
```
0. 5 0. 5 4. 0 3. 0 0. 0 2. 0 1. 0 11. 0 Milestone 3
```
```
Set up geo-fencing
and receive alerts
when a child leaves a
safe zone.
```
```
1. 0 0. 0 4. 5 3. 0 0. 0 2. 1 1. 1 11. 7 Milestone 3
```
```
Create custom
walking missions for
their children.
```
```
1. 0 0. 5 5. 5 4. 5 0. 0 2. 9 1. 4 15. 8 Milestone 3
```
```
Participate in family
challenges for shared
rewards.
```
```
1. 0 1. 0 3. 5 3. 0 0. 0 2. 1 1. 1 11. 7 Milestone 3
```
**38**


```
Module Feature Sub-Feature
```
```
Requiremen
t Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total Release^ plan
```
Social Network Corporate
Interaction

```
Participate in company-
specific challenges (for
employees).
```
```
2. 0 0. 5 3. 0 2. 0 0. 0 1. 9 0. 9 10. 3 Milestone 4
```
```
Receive company-
sponsored rewards.^1.^00.^53.^02.^00.^01.^60.^88.^9 Milestone^4
```
Impact &
Contribution

```
Donations &
Conversions
CSR
```
```
Convert points/tokens
into tree planting -
carbon offset activities.
```
```
2. 0 0. 2 2. 0 2. 0 0. 0 1. 6 0. 8 8. 5 Milestone 4
```
```
Convert points/tokens
to fund clean water
projects.
```
```
2. 0 0. 2 2. 0 2. 0 0. 0 1. 6 0. 8 8. 5 Milestone 4
```
```
Convert points/tokens
to fund education &
literacy programs.
```
```
2. 0 0. 2 2. 0 2. 0 0. 0 1. 6 0. 8 8. 5 Milestone 4
```
```
Convert points/tokens
to fund healthcare and
nutrition support.
```
```
2. 0 0. 2 2. 0 2. 0 0. 0 1. 6 0. 8 8. 5 Milestone 4
```
```
Convert points/tokens
to support
neighborhood
development & safety
initiatives.
```
```
2. 0 0. 2 2. 0 2. 0 0. 0 1. 6 0. 8 8. 5 Milestone 4
```
```
Convert points/tokens
to support cultural
preservation and arts
projects.
```
```
2. 0 0. 2 2. 0 2. 0 0. 0 1. 6 0. 8 8. 5 Milestone 4
```
**39**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total Release^ plan
```
Impact &
Contribution

```
Impact
Measurement
```
```
View the list of active
CSR projects.
```
```
1. 0 0. 5 2. 5 3. 0 0. 0 1. 8 0. 9 9. 6 Milestone 4
```
```
View detailed impact
reports (trees
planted, carbon
offset, etc.) on
external sources.
```
```
1. 0 1. 0 2. 0 1. 5 0. 0 1. 4 0. 7 7. 6 Milestone 4
```
```
View impact
certifications verified
by third parties on
external sources.
```
```
0. 5 0. 5 1. 5 4. 5 0. 0 1. 8 0. 9 9. 6 Milestone 4
```
```
Premium
Subscription
```
```
Subscribe/unsubscri
be from a Premium
membership.
```
```
0. 5 0. 5 2. 5 3. 5 0. 0 1. 8 0. 9 9. 6 Milestone 2
```
```
Process payments. 0. 0 0. 0 1. 0 5. 5 0. 0 1. 6 0. 8 8. 9 Milestone 2
```
Premium
Features

```
Exclusive
features
```
```
Exclusive challenges
for premium
```
```
2. 0 0. 5 3. 0 2. 0 0. 0 1. 9 0. 9 10. 3 Milestone 2
```
```
Brand reward for
premium
```
```
0. 5 2. 0 2. 0 2. 0 0. 0 1. 6 0. 8 8. 9 Milestone 2
```
```
Priority Customer
Support^0.^50.^01.^02.^00.^00.^90.^44.^8 Milestone^2
```
```
Advanced analytics:
number of steps and
other information - >
health insight,
recommendation
```
```
3. 0 1. 0 5. 0 6. 5 5. 0 5. 1 2. 6 28. 2 Milestone 2
```
**40**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total Release^ plan
```
Brands Brands Portal

```
Register as brand 2. 0 0. 5 2. 0 4. 0 0. 0 2. 1 1. 1 11. 7 Milestone 3
```
```
CRUD Brand Events 1. 0 0. 5 2. 0 5. 0 0. 0 2. 1 1. 1 11. 7 Milestone 3
```
```
Create Brand Mission 1. 0 1. 0 3. 0 2. 0 0. 0 1. 8 0. 9 9. 6 Milestone 3
```
```
Publish Brand Mission 0. 5 0. 0 1. 0 1. 0 0. 0 0. 6 0. 3 3. 4 Milestone 3
```
```
Update Brand Mission's
general information^0.^50.^51.^01.^00.^00.^80.^44.^1 Milestone^3
```
```
Terminate Brand
Mission^0.^50.^01.^01.^00.^00.^60.^33.^4 Milestone^3
```
```
CRUD Content:- Video-
Image- Text content^1.^02.^05.^07.^50.^03.^91.^921.^3 Milestone^3
```
```
CRUD brand rewards
(Promotional Codes,
Branded content,
Professional
development
partnerships, etc.):-
Links/Images
```
```
2. 5 1. 0 5. 0 9. 0 0. 0 4. 4 2. 2 24. 1 Milestone 3
```
```
Token rewards settings 2. 0 1. 0 3. 0 8. 5 0. 0 3. 6 1. 8 19. 9 Milestone 3
```
```
Create/update
promotional content
(location-based):-
Images/Videos pop-up
```
```
1. 0 2. 0 7. 0 7. 0 0. 0 4. 3 2. 1 23. 4 Milestone 3
```
**41**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Brands Brands Portal

```
Terminate
promotional
content
```
```
0. 5 0. 0 1. 0 4. 0 0. 0 1. 4 0. 7 7. 6 Milestone 3
```
```
Brand's Promotion
integration
```
```
1. 0 1. 0 7. 5 5. 0 0. 0 3. 6 1. 8 19. 9 Milestone 3
```
```
Report and
Analytics:- User
engagement
(analytics
integration)- Cost-
Reward redemption
rates- User
satisfaction metrics
```
```
3. 0 2. 0 6. 5 5. 0 0. 0 4. 1 2. 1 22. 7 Milestone 3
```
```
View and redeem
rewards from
partner brands.
```
```
2. 0 2. 5 7. 0 4. 0 0. 0 3. 9 1. 9 21. 3 Milestone 3
```
```
View promotional
content^1.^00.^54.^04.^00.^02.^41.^213.^1 Milestone^3
```
```
Promotional
payment based on
engagement/flat fee
```
```
1. 0 0. 5 3. 0 2. 0 0. 0 1. 6 0. 8 8. 9 Milestone 3
```
AI
recommenda
tion
(based on
application
data)

```
Groups
```
```
AI recommendations
for suitable groups
(based on location,
schedule, fitness
level).
```
```
3. 0 0. 0 1. 0 3. 0 10. 0 4. 3 2. 1 23. 4 Milestone 5
```
**42**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development Testing Management Total Release^ plan
```
AI
recommenda
tion
(based on
application
data)

```
Brands
```
```
Advertise
recommendation^3.^00.^01.^05.^010.^04.^82.^426.^1 Milestone^5
```
```
Brands
recommendation
```
```
3. 0 0. 0 1. 0 3. 5 10. 0 4. 4 2. 2 24. 1 Milestone 5
```
```
Self-learning and
improving
```
```
3. 0 0. 0 1. 0 6. 0 20. 0 7. 5 3. 8 41. 3 Milestone 5
```
```
Rating AI
recommendation
```
```
3. 0 0. 0 5. 0 7. 0 10. 0 6. 3 3. 1 34. 4 Milestone 5
```
```
Mission/Content/Rou
te recommendation
```
```
3. 0 0. 0 1. 0 3. 0 10. 0 4. 3 2. 1 23. 4 Milestone 5
```
```
Community
recommendation
```
```
3. 0 0. 0 1. 0 3. 0 10. 0 4. 3 2. 1 23. 4 Milestone 5
```
**43**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Dashboard &
Analytics Analytics

```
Google Analytics
integration for user
behavior tracking.
```
```
1. 0 0. 0 7. 0 4. 0 0. 0 3. 0 1. 5 16. 5 Milestone 1
```
```
Predictive analytics
for trend forecasting.
```
```
2. 0 0. 0 2. 0 5. 0 15. 0 6. 0 3. 0 33. 0 Milestone 5
```
```
Analytics and
measurement for
CSR project impact.
```
```
5. 0 4. 0 8. 0 12. 0 0. 0 7. 3 3. 6 39. 9 Milestone 4
```
```
General dashboard:-
Total
user/admin/mission-
Token/Financial
dashboard-
Event/Mission
dashboard
```
```
7. 0 4. 0 8. 0 11. 5 0. 0 7. 6 3. 8 41. 9 Milestone 1
```
User &
Community
Management

```
User
Management
```
```
Manage user
accounts (view, lock,
unlock, delete).
```
```
2. 0 1. 0 5. 5 9. 5 0. 0 4. 5 2. 3 24. 8 Milestone 1
```
```
Manage and
moderate user-
generated content
(posts, reports,
routes).
```
```
2. 0 1. 0 5. 0 12. 0 0. 0 5. 0 2. 5 27. 5 Milestone 1
```
```
Automated system
for detecting
inappropriate content.
```
```
5. 0 0. 0 0. 0 10. 0 15. 0 7. 5 3. 8 41. 3 Milestone 3
```
**44**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
User &
Community
Management

```
User
Management
```
```
Ban/unban users for
violations.
```
```
1. 0 1. 0 3. 0 5. 0 0. 0 2. 5 1. 3 13. 8 Milestone 1
```
```
Manage the
mentorship system. 1.^01.^03.^05.^00.^02.^51.^313.^8 Milestone^3
```
System &
Economy
Configuration

```
System
Configuration
```
```
Manage and
configure the token
economy (conversion
rates, earning rules).
```
```
1. 0 0. 5 2. 0 6. 5 0. 0 2. 5 1. 3 13. 8 Milestone 1
```
```
Manage gamification
systems (leaderboard
settings, create new
badges).
```
```
1. 0 0. 5 2. 0 4. 0 0. 0 1. 9 0. 9 10. 3 Milestone 1
```
```
Configure the
parameters of the
fraud prevention
system.
```
```
1. 0 0. 5 2. 0 4. 0 0. 0 1. 9 0. 9 10. 3 Milestone 3
```
```
Manage Passport
and Certification
templates.
```
```
1. 0 0. 5 2. 0 3. 0 0. 0 1. 6 0. 8 8. 9 Milestone 1
```
```
Manage privacy
policies and terms of
service.
```
```
1. 0 0. 5 2. 0 2. 0 0. 0 1. 4 0. 7 7. 6 Milestone 1
```
```
Configure system
settings per user type
(rewards, features).
```
```
1. 0 0. 5 2. 0 2. 5 0. 0 1. 5 0. 8 8. 3 Milestone 1
```
**45**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Content &
Event
Management

```
Content
Management
```
```
CRUD destinations
and their related
content.
```
```
2. 0 0. 5 2. 5 4. 5 0. 0 2. 4 1. 2 13. 1 Milestone 2
```
```
Moderate user-
submitted routes.
```
```
2. 5 0. 5 2. 5 4. 5 0. 0 2. 5 1. 3 13. 8 Milestone 1
```
```
Mission
Management
```
```
Create Mission with:-
Related event-
Condition (time,
location, brands,
etc.)- Rewards- User
group- Other content
with
images/videos/links
```
```
2. 0 0. 5 2. 0 5. 0 0. 0 2. 4 1. 2 13. 1 Milestone 2
```
```
Publish Mission 0. 0 0. 0 1. 0 1. 0 0. 0 0. 5 0. 3 2. 8 Milestone 2
```
```
Update Mission
general information
```
```
1. 0 0. 5 1. 0 2. 0 0. 0 1. 1 0. 6 6. 2 Milestone 2
```
```
Terminate Mission 0. 0 0. 0 0. 5 0. 5 0. 0 0. 3 0. 1 1. 4 Milestone 2
```
```
Event
Management
```
```
CRUD Event with:-
Time- General
information (name,
banner, etc.)- Other
content with
images/videos/links
```
```
2. 5 0. 5 4. 0 6. 0 0. 0 3. 3 1. 6 17. 9 Milestone 3
```
Safety &
Emergency
Management

```
Safety
Management
```
```
Manage community-
reported safety data.
```
```
2. 0 0. 5 3. 0 5. 0 0. 0 2. 6 1. 3 14. 4 Milestone 1
```
**46**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
```
B 2 B
Management
```
```
B 2 B
(Enterprise)
```
```
Manage enterprise
subscription plans.^2.^00.^54.^07.^50.^03.^51.^819.^3 Milestone^4
```
```
Manage company
members and
company-specific
challenges.
```
```
1. 0 1. 0 3. 0 5. 0 0. 0 2. 5 1. 3 13. 8 Milestone 4
```
```
System
Administratio
n
```
```
Admin System
```
```
Manage administrator
roles and
permissions.
```
```
2. 0 1. 0 4. 0 9. 0 0. 0 4. 0 2. 0 22. 0 Milestone 1
```
```
Monitor system
health, view logs, and
error reports.
```
```
1. 0 0. 5 8. 0 9. 5 0. 0 4. 8 2. 4 26. 1 Milestone 1
```
```
Perform data backup
and recovery.
```
```
0. 0 0. 0 0. 0 10. 0 0. 0 2. 5 1. 3 13. 8 Milestone 1
```
```
Premium
Subscription
```
```
Configure premium
plan benefits and
pricing.
```
```
2. 0 1. 0 3. 0 5. 0 0. 0 2. 8 1. 4 15. 1 Milestone 2
```
```
Manage the
redemption of
exclusive rewards.
```
```
1. 0 0. 5 3. 0 5. 0 0. 0 2. 4 1. 2 13. 1 Milestone 2
```
```
CSR
Management
```
```
CSR
Management
```
```
CRUD CSR projects. 2. 0 1. 0 4. 0 4. 0 0. 0 2. 8 1. 4 15. 1 Milestone 4
```
```
Manage and update
impact reports
(reforestation, water,
etc.).
```
```
1. 0 0. 5 2. 0 5. 0 0. 0 2. 1 1. 1 11. 7 Milestone 4
```
### WBS - ADMIN

**47**


```
Module Feature Sub-Feature Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
```
CSR
Management
```
```
CSR
Registration
process
```
```
Register CRS with:
```
- Funds
- Evidence. etc.

```
2. 0 1. 0 4. 0 4. 0 0. 0 2. 8 1. 4 15. 1 Milestone 4
```
```
Approve/Reject CSR 1. 0 0. 5 2. 0 3. 0 0. 0 1. 6 0. 8 8. 9 Milestone 4
```
```
Community
Management
```
```
Community
```
```
Create Community
(by admin)
```
```
1. 0 1. 0 2. 0 4. 5 0. 0 2. 1 1. 1 11. 7 Milestone 1
```
```
Update community
setting^2.^00.^52.^05.^50.^02.^51.^313.^8 Milestone^1
```
```
Ban community 1. 0 0. 5 1. 0 3. 0 0. 0 1. 4 0. 7 7. 6 Milestone 1
```
```
Customer
Support
```
```
Chat
```
```
Allows customer
support to chat 1.^01.^04.^08.^00.^03.^51.^819.^3 Milestone^2
```
```
Ticket User^ support^ tickets
handling
```
```
2. 0 1. 0 6. 0 8. 0 0. 0 4. 3 2. 1 23. 4 Milestone 2
```
```
Brand
Management
```
```
Brand
management
```
```
View brand list/detail 1. 0 1. 0 4. 0 6. 5 0. 0 3. 1 1. 6 17. 2 Milestone 3
```
```
Approve/reject brand 0. 5 0. 5 2. 0 3. 0 0. 0 1. 5 0. 8 8. 3 Milestone 3
```
```
View brand analytics-
Engagement- Cost-
Content
```
```
3. 5 2. 0 7. 0 12. 0 0. 0 6. 1 3. 1 33. 7 Milestone 3
```
```
Terminate brand 1. 0 0. 0 2. 0 4. 0 0. 0 1. 8 0. 9 9. 6 Milestone 3
```
```
Brand
transaction
management
```
```
Brand transaction
view and export
(.csv):- Promotional
content fee- Fixed
Sponsorship Fees
```
```
3. 0 1. 0 8. 5 10. 0 0. 0 5. 6 2. 8 30. 9 Milestone 3
```
### WBS - ADMIN

**48**


```
Module Feature Sub-Feature
```
```
Requirement
Analysis
```
```
UI/UX
Design
```
```
FE/Mobile
Development
```
```
BE
Development
```
```
AI/Web 3
Development
```
```
Testing Management Total Release plan
```
Brand
Management

```
Brand
dashboard
```
- Promotion
Transaction/Cost
- Engagement
- Active time

```
2. 5 2. 0 5. 0 7. 0 0. 0 4. 1 2. 1 22. 7 Milestone 3
```
Social
management

```
User
dashboard
```
```
User dashboard with
Point System
```
```
4. 5 2. 0 4. 0 6. 5 0. 0 4. 3 2. 1 23. 4 Milestone 1
```
```
Automated
moderation
```
- Scan for
Inappropriate
content-
Moderation for age
- based content

```
5. 0 0. 0 0. 0 10. 0 20. 0 8. 8 4. 4 48. 1 Milestone 4
```
```
Ban/Unban
user
```
```
Including:
```
- Ban/Unban user
- Approve/Reject
appeal

```
2. 0 1. 0 5. 0 8. 5 0. 0 4. 1 2. 1 22. 7 Milestone 1
```
```
Content
management
```
- Content list/detail
- Remove
content/Mark as
inappropriate

```
2. 0 1. 0 5. 0 8. 5 0. 0 4. 1 2. 1 22. 7 Milestone 1
```
**49**


**Sprint 1 Sprint 2 Sprint 3 Sprint 4 Sprint 5 Sprint 6 Sprint 7 Sprint 8 Sprint 9 Sprint 10 Sprint 11 Sprint 12**

**Milestone 1**

**Milestone 2**

**Milestone 3**

**Milestone 4**

**Milestone 5**

**50**

**Total timeline: 24 working weeks (6 working months)**

**_*Sprint duration: 2 weeks_**


**Position Number of engineers**

Project Manager 1

Business Analysis 4

Developer 9

Designer 2

Quality Assurance 4

**51**


```
52
```
**1. Design**

```
Wireframes / UX flow
UI design files & assets
```
**2. Source Code**

```
Full source code (frontend, backend, etc.)
Git repo access
```
**3. Deployment**

```
Deployment guide
Environment setup (dev/staging/prod)
```
**4. Technical Docs**

```
System architecture
API documentation
Integration & security guide
```
**5. Testing**

Test plan & QA report

**6. Operations**

```
Admin/operation manual
Maintenance & monitoring guide
```
###### Project Delivery Checklist

WERN System Development


**52**

###### Detailed Breakdown of Costs

**Estimate cost $**^715 **,**^000

**Work Package**

```
Requirement Analysis & Wireframe
```
```
UI/UX design
```
```
Development
```
**Total**

```
Testing
```
```
Project Management
```
**3146**

**Efforts**

**(Man-day)**

```
270
```
```
132. 5
```
```
1885. 5
```
```
572
```
```
286
```
**Cost by**

**activities**

```
$ 61 , 364
```
```
$ 30 , 114
```
```
$ 428 , 523
```
**$ 715 , 000**

```
$ 130 , 000
```
```
$ 65 , 000
```
**Work Package**

**Cost by**

**features**

```
Milestone 1 :
Core gamification system & core social network
```
```
$ 255 , 875
```
```
$ 187 , 344
```
```
$ 158 , 594
```
**Total 3146 $ 715 , 000**

```
Milestone 4 :
Corporate & Corporate Social Responsibility
```
```
$ 61 , 156
```
**Efforts**

**(Man-day)**

```
1125. 9
```
```
824. 3
```
```
697. 8
```
```
269. 1
```
```
228. 9 $ 52 , 031
```
```
Milestone 2 :
Upgraded gamification system & upgraded social network
```
```
Milestone 3 :
Brand & Partnership Exploration
```
```
Milestone 5 :
AI Recommendation Integration
```
WERN System Development **53**


```
Milestone
```
```
Phase /
Deliverable
```
```
Description
```
```
Payment
(USD)
```
```
% of
Total
```
```
Payment
Timing
```
```
Milestone 1
```
- Core
gamificatio
n system &
core social
network

```
Phase 1. 1 –
Design &
Architecture
(Deposit)
```
```
Project kick-off,
UI/UX wireframes,
technical design,
and architecture
approval
```
```
$ 75 , 000 11 % Deposit^ before
project start
```
```
Phase 1. 2 –
Core
Development
```
```
Core gamification
logic, profile, and
social module
delivery
```
```
$ 130 , 000 18 %
```
```
Upon
completion of
development
phase
```
```
Phase 1. 3 –
UAT &
Acceptance
```
```
Testing, bug fixes,
and client
acceptance
```
```
$ 50 , 000 7 %
```
```
After
acceptance of
Milestone 1
```
```
Subtotal Milestone 1 $ 255 , 000 36 %
```
**52**

###### Payment Terms

**54**

```
The total project cost is USD 715 , 000 , divided into 5 main milestones.
Each milestone is further split into smaller phases for better progress control and
cash flow management.
A deposit payment of USD 75 , 000 (approx. 11 %) will be made before project
commencement (Phase 1. 1 ).
Subsequent phases will follow a rolling payment schedule, where payment for
each phase is made upon completion and acceptance of the previous phase.
The final payment will be settled after the full acceptance of all deliverables under
Phase 5. 2.
All payments are to be made via bank transfer in USD.
In case of delay, the Contractor reserves the right to suspend ongoing work or
adjust delivery timelines until payment is received.
Any disputes related to invoicing must be raised by the Client within five ( 5 )
business days of receipt of the invoice. If no objection is raised within this period,
the invoice shall be deemed accepted.
```
**Details:**

WERN System Development


```
Milestone Phase^ /
Deliverable
```
```
Description Payment
(USD)
```
```
% of
Total
```
```
Payment
Timing
```
```
Milestone 2
```
- Upgraded
gamificatio
n system &
upgraded
social
network

```
Phase 2. 1 –
Design &
Planning
```
```
Functional
upgrade design
and sprint
planning
```
```
$ 55 , 000 8 %
```
```
Start upon
payment for
Phase 1. 3
```
```
Phase 2. 2 –
Development
```
```
Delivery of
upgraded
gamification and
enhanced social
features
```
```
$ 95 , 000 13 %
```
```
After
completion of
development
```
```
Phase 2. 3 –
Testing &
Acceptance
```
```
QA, UAT, and
deployment
```
```
$ 37 , 000 5 %
```
```
After
acceptance of
Milestone 2
```
```
Subtotal Milestone 2 $ 187 , 000 26 %
```
```
Milestone 3
```
- Brand &
Partnership
Exploration

```
Phase 3. 1 –
Development
```
```
Implementation
of brand &
partnership
integration
features
```
```
$ 110 , 000 15 %
```
```
Start upon
payment for
Phase 2. 3
```
```
Phase 3. 2 –
Acceptance
```
```
UAT, testing, and
approval by Client
```
```
$ 48 , 000 7 % After
acceptance of
Mil t 3
Subtotal Milestone 3 $ 158 , 000 22 %
```
```
Milestone 4
```
- Corporate
& CSR

```
Phase 4. 1 –
Development
```
```
CSR module
development and
corporate
dashboard setup
```
```
$ 40 , 000 6 %
```
```
Start upon
payment for
Phase 3. 2
```
```
Phase 4. 2 –
Acceptance
```
```
Testing and client
approval
```
```
$ 20 , 000 3 % After
acceptance of
Mil t 4
Subtotal Milestone 4 $ 60 , 000 8 %
```
```
Milestone 5
```
- AI
Recommen
dation
Integration

```
Phase 5. 1 –
Development
```
```
Build and
integrate AI
recommendation
module
```
```
$ 35 , 000 5 %
```
```
Start upon
payment for
Phase 4. 2
```
```
Phase 5. 2 –
Acceptance
```
```
UAT, tuning, and
client acceptance $^17 ,^0002 %
```
```
Final payment
after
acceptance of
```
```
Subtotal Milestone 5 $ 52 , 000 7 %
```
```
Total Project $ 715 , 000 100 %
```
**52**
WERN System Development **55**


**52**

###### Assumption

WERN System Development **56**

```
1 Purpose of Estimation Note
```
```
1.1 Purpose of estimation: evaluate the scope of work according torequirements which were described in documents listed in 1.2.
```
```
1.2 Source for estimation
```
```
+ Documents provided by Customer
```
```
+ Discuss with customer through Q&A list and meeting/chat
```
```
2 Scope of work
```
```
2.1
```
```
This is a new development from scratch. No baseline project/source
code will be provided. The Hitex's responsibility/commitments are
stated in the WBS sheet.
2.2 Work scope
```
```
+ Studying requirement+ Creating estimation and project plan+
Creating the project+ Executing test cases.+ Delivering source code+
Supporting production deployment+ Supporting customer after
release
```
```
+ Production deployment, if not specified, is
limited to a minimal setup. A more complex
setup, if required, should be put into
discussion and the estimation could be
revised.
```
```
2.3 Work is NOT in scope
+ Requirements that are not described in sheet WBS of this
document.+ Providing manual test documentation+ Creating the
production enviroment and other 3rd party services+ Setting up
CI/CD, monitoring production environment or other DevOps tasks+
Publishing to the stores
3 Change request
```
```
3.1 Any feature which is not desbribed in sheetdiscussion before deciding whether to execute.^ [WBS] should be put into
```
```
3.2 If the requirement will be changed, estimation must be revised andmight need to be put into budget discussion if the change is over 5%
```
```
4 Project constrains
```
```
4.1
```
```
Testing on:- Chrome on Window 11 or similar- iPhone X, iPhone 8
(iOS version 12.x and above) or similar- Android (Samsung Galaxy
S8, Note 9 - Android version 9.0) or similar
```
```
Referred to as the latest version
```
```
4.4
```
```
The interface processing will standardize the design for the iPhone X
and the Chrome browser with 1080p resolution, while the other
screens will adjust themselves relatively.
4.5 Language: Multilanguage
5 Deliverables
5.1 Estimation and Plan
5.2 Source code
5.3 Design documents UI Design
6 Issues and risk Solution/Mitigation plan
```
```
6.1
```
```
Documents which provided by customer have not completed yet.
Hence, for some parts/ functions, Hitex will make our own
assumption on that.
```

**52**

###### Assumption

WERN System Development **57**

```
7 Acceptance Criteria Define bug level
```
```
7.1 All requirements are fullfilled.
```
```
7.2
```
```
When deploying on Production environment, there are no errors
L1, L2, L3 after Customer's UAT time.Note: L4 errors will be
investigated and processed in maintaince contract
```
```
L1 Serious problems such as stopping the
systemL2 Error of specsL3 Improvement
requirements Issues supposed to affect user
usability Issues that depend on the ability to
handle devices L4 Inquiry required
Problems that are hard to reproduce, steps are
not clear Problems that are supposed to not
affect user usability
```
```
8 Communication plan
```
```
8.1 Team will send report to customer weekly by email or otherchannel mutually agreed by 2 sides.
```
```
8.2 Hitex and customer would have weekly meeting via Skype videocall or other conference call video mutually agreed by 2 sides. Specific dates and time will be determinedbefore the project starts
```
```
8.3
```
```
Daily communication will be carried out via Telegram or email:+
Chat channels/ Q&A file is used to discuss about QnAs when
analyzing and understanding project requirements / tasks+ Email
for discuss important contents and confirming the agreed content
through quick meetings or discuss via chat+ Discuss via Telegram
only for quick and brief communication.
```
```
8.4 English is used for communication.
```
```
9 Guarantee
```
```
9.1 Hitex will guarantee this project 3 months after final delivery.
```
```
9.2
```
```
Guarantee conditions:- All bugs related to Hitex's scope.-
Response time for bug fixing requests is 2 days, and the
timeframe for bug fixing will be informed case by case or within 5
working days by default.
```
```
1 Client's responsibilities Notes
```
```
1.1
```
```
Answer all questions related to the project within 2 days timeframe
by default. For urgent cases, the response time could be reduced
to 1 day timeframe.
```
```
1.2 Do UAT (User Acceptance Test). The UAT should not take longerthan 10 business days from final delivery date.
```
```
1.3 Provide information of accounts/servers in case needed fordeployment/integration
```
```
1.4 Pay all costs related to running third party services including testingperiod
```

# Thank You

**For inquiries, contact us.**

hitexglobal.vn | web 3 @hitexglobal.vn

**In conclusion, Hitex Global is confident in its ability to deliver a reliable,**

**secure, and scalable blockchain-based digital solution that meets the**

**objectives outlined in this tender. Our approach is focused on compliance,**

**quality, and timely delivery in alignment with government standards and**

**procedures.**

**We are fully committed to working transparently with the concerned**

**authorities throughout all project phases, ensuring clear communication,**

**knowledge transfer, and measurable outcomes.**

**We appreciate the opportunity to participate in this tender and look**

**forward to contributing to Dubai’s ongoing digital transformation initiatives.**

```
Ngo Dang Cuong
General Director
```

