# RentIQue System Description and Architecture

**Purpose:** Confirmed requirements and conceptual architecture for Chapter 3 work.  
**Baseline confirmed:** 2026-10-07, after the project owner's detailed review of the revamped Analysis and the consolidated understanding.  
**Latest focused update:** 2026-10-13 — both Owner and Staff may publish/unpublish inventory items. Boutique publication remains Owner-controlled. The activity handoff uses the saved Analysis actors/actions and six broader flows.  
**System title:** *RentIQue: A Web-Based Platform for Rental Boutique Discovery and Boutique Management in Bohol.*

Use [RentIQue Status.md](RentIQue%20Status.md) for revision progress, chapter/reference differences, open decisions, and change history. This reference records confirmed requirements; it does not claim those requirements are already implemented in the application or fully written in Chapter 3. The 2026-10-13 written-guide revision updates Markdown and memory only; Chapter 3, the tracker, and existing drawings are preserved.

## 1. System overview

RentIQue is a web platform for discovering clothing-rental boutiques in Bohol and digitizing participating boutiques' rental operations. Guests and Customers browse approved, public boutiques and garment listings. Boutique Owners and Staff operate private management workspaces. An Admin representing DTI reviews boutique registrations and manages Customer and Owner account status.

The scope is clothing/formal-wear rental in Bohol, not other rental sectors. Dress Dreams in Tubigon is the partner identified in the revised Chapters 1–2; other interviewed boutiques are research sources rather than project partners. The application is a capstone web prototype. Describing the Admin as a DTI representative is a system role, not new evidence of external authorization or panel acceptance.

## 2. Scope and boundaries

- Public boutique discovery, location map, catalog filters, garment details, and item reviews. The map shows boutique locations without live tracking.
- Private inventory, boutique customer records, in-person rental agreements, and offline transaction recording. Customer inquiries do not create reservations or hold stock.
- Read-only AI with role-specific access, separate dashboard recommendations, and measurement-comparison fitting guidance. There is no virtual fitting or generated body model.
- In-app chat, rental/status, and follower notifications. Email/SMS notification delivery and delivery services remain outside scope.
- Descriptive Owner reports, including generally specified sales and item-condition reports. Predictive analytics and financial forecasting remain excluded.
- No online payment processing, spreadsheet import, or customer-created online bookings that reserve stock.

## 3. Actors and use cases

Keep four actors and six use cases. Reviews, messaging, saves/follows, AI, fitting guidance, and customer records belong within these use cases rather than separate use-case titles.

**Admin naming (panel, Fegi 2026-10-29):** the chapter says "Admin (DTI)" only in the four-actors sentence of 3.1, in "The Admin (DTI) is capable of:" and in the use case diagram. Everywhere else (use-case paragraphs, headings, activity diagrams, 3.2 tables, PH2) it is just "Admin". The Admin is still the DTI representative. In these project notes both names mean the same actor.

| Use case | Actors | Responsibility |
| --- | --- | --- |
| Manage Accounts | Admin (DTI), Boutique Owner, Boutique Staff, Customer | Separate role accounts and profiles; Admin (DTI) views Customer/Owner accounts and suspends or restores them; Owners create and manage Staff accounts. |
| Manage Boutique | Admin, Boutique Owner, Boutique Staff, Customer | Registration review and visibility eligibility; Owner boutique publication; Customer boutique/item discovery, filters, map, bookmarks, inquiries, fitting guidance, and AI. Owner/Staff answer inquiries and use their respective assistants. |
| Manage Inventory | Boutique Owner, Boutique Staff | Owner/Staff add, view, edit, archive, and publish/unpublish inventory items; maintain details, records, availability, and condition. Customer browsing is represented under Manage Boutique. |
| Manage Rentals | Boutique Owner, Boutique Staff, Customer | Personnel create/manage rentals and boutique customer records; Customers approve account-link requests and read their own linked rentals. |
| Manage Transactions | Boutique Owner, Boutique Staff, Customer (own linked records only) | Personnel record charges, offline payments/refunds and corrections; Customers read linked transaction details. |
| Generate Reports | Boutique Owner, Admin (DTI) | Owner: descriptive reports for the Owner's boutique. Admin (DTI) (added 2026-10-27 on panel suggestion): count reports on boutique registrations, Owner accounts and Customer accounts. Both over daily, weekly, monthly, and yearly periods. |

Operational records remain isolated by boutique. Admin (DTI) registration/account duties do not grant access to private chats, individual rentals/payments, or the Owner's boutique reports; the Admin (DTI) reports are counts only. Staff cannot access Owner-specific data or Owner-only reports. Customers may read only their own workspace and approved linked operational records.

The actor grouping above follows the saved Analysis for the 2026-10-13 activity handoff. Confirmed 2026-10-14: Customer has no Manage Inventory association. The master Use Case page and the embedded chapter figure match this (17 associations); the standalone PNG was re-exported from the master on 2026-10-14. Following and other earlier detailed rules remain recorded in this reference but are not added to the Analysis-based handoff where absent from its source wording.

## 4. Accounts, access, and lifecycle

### 4.1 Separate role accounts and sign-in

- Customer, Owner, and Staff accounts are separate identities with separate profiles/access. The same email or Google identity may be used across roles, with at most one active account per role for that association.
- Users select Customer, Owner, or Staff before email/password or Google sign-in. This is not one shared account switching roles.
- Activity diagrams (panel, 2026-10-27) do not draw the role-select or "Display Register and Sign in options" steps: each diagram already belongs to one actor, so it starts at Register or Sign in. The behavior above is unchanged.
- Customers and Owners can register/sign in with email/password or Google. The initial Admin account is created during setup, outside public registration.
- An Owner creates a Staff account using the Staff member's supplied email and an initial password. Staff cannot self-register. Matching Google sign-in opens the existing Staff account; it does not create a new Staff identity.
- One Owner operates one boutique; each boutique has one Owner. There is no fixed Staff-count cap. This is the project owner's adopted policy, not evidence that the panel accepted an unlimited maximum.

### 4.2 Staff deactivation and identity preservation

Each active Staff account belongs to one boutique at a time. Owner deactivation removes access and releases its email/Google association while preserving the old identity and historical attribution. A later employer creates a new Staff identity using the released email; this does not transfer access to the old boutique's records. To reactivate the old identity, its Owner attaches an unused email supplied by that Staff member, including the original email if still free.

Admin suspension of the parent boutique temporarily blocks Staff access but retains Staff identities and email/Google associations; restoration restores eligible Staff access. Owner archiving (= delete) ends Staff access for good. Both differ from explicitly deactivating an individual Staff account.

### 4.3 Archiving and suspension

- Owner archiving closes the Owner role account and boutique together, removes public boutique/item visibility, and disables Staff operational access. It is blocked while any rental piece is Scheduled or Ongoing.
- Archive is the documentation word for **delete** (Fegi, 2026-11-05): it is final, with no restore path.
- Customer archiving (= delete) is final and may occur during active rentals because Customers do not control rental status. Boutique records and operations remain intact.
- Admin may suspend Customer or Owner accounts for violations, one role account at a time. Other role accounts sharing the identity are unaffected. Staff status is managed exclusively by the Owner.
- Owner suspension hides boutique/items and blocks Owner/Staff operations until Admin restores access.
- Customers retain read access to existing approved linked rental/transaction history when a boutique is unpublished, archived, or suspended, subject to the Customer account itself being accessible.

### 4.4 Account status words (Fegi, 2026-11-05)

Use one word per status and one meaning per word, matching USER.status:

| Word | Who | When | Comes back? |
| --- | --- | --- | --- |
| Archive | Account holder (Boutique Owner for the boutique account, Customer for the customer account) | Holder leaves for good; the chapter uses it in place of "delete" | Not discussed in the chapter (treated as final) |
| Deactivate | Boutique Owner, Staff accounts only | Owner removes a staff member (there is no separate "remove" or "delete" for Staff) | Owner activates it again |
| Inactive | System | 120 days without activity (warning email at 90 days) | Owner reactivates the boutique account (sign in + email code); Owner restores Inactive Staff |
| Suspend | Admin | Violation | Admin restores |

- "Boutique account" = the account the Boutique Owner holds. The Admin oversees Customer and boutique accounts only, not Staff accounts.
- Staff accounts are created by invitation to the staff member's own email; the staff member sets the password. Staff cannot archive their own account.
- Inactivity is measured by last activity, not last sign-in (field to become USER.last_active_at).
- Settled 2026-11-05 (Fegi): "archive for documentation is just a soft way of saying delete". No restore path for archived Owner or Customer accounts; the 2026-10-07 "reversible" lines above were corrected.

## 5. Main user flows

### 5.1 Registration and publication

The Owner registers, creates one boutique, and submits the DTI Business Name Registration Certificate, Mayor's/Business Permit, and BIR Certificate of Registration. Admin approves or rejects the submission; rejection includes a reason and permits resubmission. Pending Owners may prepare inventory and digitize rentals privately. Approval permits publication rather than automatically publishing the boutique or all inventory. Only the Owner controls boutique publication; Owner and Staff may publish/unpublish inventory items. Pending/unapproved boutiques and inventory remain outside public discovery.

### 5.2 Inventory, discovery, fitting, and interactions

- A public catalog item represents a garment design and groups multiple individually identified physical pieces, potentially with different sizes. Each piece has its own measurements, condition, availability, and rental history. These are not anonymous pooled quantities.
- Owner/Staff may add, edit, archive, and publish/unpublish inventory items. This 2026-10-13 publication permission supersedes the earlier Owner-only item rule. Archiving hides the affected inventory and prevents new rentals while existing Scheduled/Ongoing rentals remain usable through return/cancellation.
- Guests and Customers browse public items of approved, public boutiques and filter by category, size, event, price, and location. Rental status does not automatically change publication; Owner/Staff control item visibility while the Owner controls boutique visibility.
- Signed-in Customers bookmark boutiques/items. Following is a separate boutique relationship/list that includes updates and notifications; exact notification triggers are undecided.
- One Customer–boutique conversation can reference several items and cover inquiries, linked rentals, payment details, and change/cancellation requests. There are not separate mandatory item threads.
- Measurement guidance compares the Customer's provided/optionally saved measurements against the selected physical piece's measurements. It provides guidance rather than a virtual fitting. **Actor confirmed 2026-10-15:** Fegi selected Customer-only fitting guidance for B2; Owner and Staff do not use fitting-aid actions in this flow. This resolves the handoff/chapter attribution question; the saved chapter's Owner/Staff wording remains for a separately authorized alignment.
- Customer dashboard recommendations are separate from conversational AI. **Guest access confirmed 2026-10-15:** Fegi explicitly allows Guests to view these recommendations too; B2 includes recommendations among public discovery actions, without a sign-in gate. This does not make bookmarks, fitting, inquiries or conversational AI public. Recommendation inputs, dataset, method, and evaluation remain undecided.

### 5.3 Rental creation and availability

Customer and boutique fit the garment and agree on the rental in person. Owner/Staff creates and maintains the booking. It may include multiple physical pieces with independent rental dates and statuses: Scheduled, Ongoing, Returned, or Cancelled. Scheduled rentals reserve their dates and block overlapping commitments for those pieces. Personnel confirm pickup and return; dates alone do not change these statuses. Cancelling one piece does not cancel the others.

The overall booking status is derived automatically from its pieces, but the exact aggregation rules remain to be discussed. Do not invent status precedence or a mixed-status formula. Customers view linked records and request changes/cancellation through chat; personnel make the operational changes.

### 5.4 Boutique customer records and linking consent

Both walk-ins and account holders have boutique-local customer records. Personnel may edit local names/contact details without editing the shared Customer account profile. Walk-in records do not grant login access. Each boutique sees only its own customer records, notes, and operational history.

Personnel may send a rental-link request to an existing Customer account. The Customer sees enough booking information to recognize the request, and Approve activates the link and linked-history access. Reject leaves the booking intact and boutique-only; personnel may correct a mistake and send another request. A later Customer registration cannot link earlier walk-in rentals, either automatically or manually; only future rentals may link. Exact entity names/fields and request-preview details are not finalized database/interface specifications.

### 5.5 Transactions and reviews

Show booking charges (item rental costs, services, and fees) separately from actual completed offline payments and refunds. Entries record amount, date, method, and status; pending money movements are not part of payment/refund history. The overview shows total costs, outstanding balance, and payment history. Customers read the same details for their own approved linked bookings. Personnel may correct entries while retaining who changed them, when, and prior values. Cancellation does not automatically erase charges or refund money; personnel decide adjustments/refunds under the agreed boutique terms. Exact financial field/status vocabulary and balance edge cases remain implementation details rather than settled report metrics.

Reviews unlock only when every piece in the booking is Returned or Cancelled. Only returned items are reviewable, with one review per public catalog item per completed booking even when several pieces of that item were rented. Reviews are public on the item; every eligible review contributes equally to the boutique average. A returned piece does not independently unlock a review while another piece in its booking remains Scheduled/Ongoing.

### 5.6 AI and reports

| Assistant | Authorized read access | Boundary |
| --- | --- | --- |
| Customer | Approved public discovery plus own profile, measurements, follows/bookmarks, approved linked rentals/transactions, reviews, and own boutique chats | No other Customer's private data; no record changes. |
| Owner | Everything the Owner may view for their own boutique, including operations, registration documents, Staff profiles/contact details, chats, and reports | No other boutique's private data; no record changes. |
| Staff | Assigned-boutique permitted operations and individual booking financial details | No Owner-specific data, Owner-only reports, or financial summaries across bookings; no record changes. |

Staff AI can explain one booking's costs, payments, refunds, and balance. It cannot compute sales/collection summaries across bookings. Customer personal-data access is an intentional expansion of the superseded discovery-only rule.

Only the Owner generates descriptive reports for their boutique. Named report areas are rental counts over time, item rental frequency, item condition, and sales, over daily/weekly/monthly/yearly periods. Sales remains a general label: cash collections versus charges, exact metrics, and layouts are not decided. Item-condition report contents are also open. Staff is not a Generate Reports actor. **Update 2026-10-27 (panel suggestion, Fegi-confirmed):** Admin (DTI) is now a Generate Reports actor with three count-only reports over the same periods: Boutique Registration Report (pending, approved, rejected), Boutique Owner Account Report and Customer Account Report (new, active, archived, suspended). No rental, money or chat data; this supersedes "Admin is not a Generate Reports actor". No predictive analytics or financial forecasts are authorized.

## 6. Conceptual architecture

This is a behavior-level model, not a framework, hosting, authentication-vendor, or AI-model commitment.

```mermaid
flowchart LR
  G[Guest] --> PUB[Approved public boutiques and catalog]
  C[Customer role account] --> CW[Own workspace and boutique conversations]
  O[Owner role account] --> OW[Boutique management and publication]
  S[Staff role account] --> SW[Assigned boutique operations]
  A[Setup Admin] --> AW[Customer and Owner status; registration review]
  PUB --> APP[RentIQue application]
  CW --> APP
  OW --> APP
  SW --> APP
  AW --> APP
  APP --> AUTH[Role accounts, sign-in associations, boutique access]
  APP --> OPS[Catalog pieces, customer records, rentals, charges and payments]
  APP --> MSG[Customer-boutique chat and in-app notifications]
  APP --> AI[Read-only AI with distinct role permissions]
  APP --> REC[Separate recommendation feature: method open]
  APP --> RPT[Owner-only descriptive reports]
  OPS --> DATA[(Boutique-scoped operational records)]
  AUTH --> ID[(Separate account identities and retained attribution)]
  AI --> DATA
  RPT --> DATA
  APP --> FILES[(Images and registration documents)]
```

Access checks apply to direct views, AI retrieval, and reports. Public visibility, account access, physical-piece availability, and archival state are distinct responsibilities. The diagram's AI connection does not grant every role access to all operational data.

## 7. Conceptual data model

These are relationships and invariants for a later relational-design revision, not final table names or migrations.

```mermaid
erDiagram
  ROLE_ACCOUNT ||--o{ SIGNIN_ASSOCIATION : authenticates_through
  ROLE_ACCOUNT ||--o{ STAFF_ASSIGNMENT : receives
  BOUTIQUE ||--o{ STAFF_ASSIGNMENT : has
  BOUTIQUE ||--o{ REGISTRATION_DOCUMENT : submits
  BOUTIQUE ||--o{ CATALOG_ITEM : lists
  CATALOG_ITEM ||--|{ PHYSICAL_PIECE : groups
  BOUTIQUE ||--o{ CUSTOMER_RECORD : maintains
  CUSTOMER_RECORD ||--o{ RENTAL : rents
  BOUTIQUE ||--o{ RENTAL : manages
  RENTAL ||--|{ RENTAL_LINE : contains
  PHYSICAL_PIECE ||--o{ RENTAL_LINE : committed_as
  RENTAL ||--o{ CHARGE : records
  RENTAL ||--o{ PAYMENT_REFUND : records
  RENTAL ||--o{ LINK_REQUEST : receives
  ROLE_ACCOUNT ||--o{ LINK_REQUEST : approves_or_rejects
  RENTAL ||--o{ REVIEW : permits_after_completion
  CATALOG_ITEM ||--o{ REVIEW : receives
  ROLE_ACCOUNT ||--o{ REVIEW : writes
  ROLE_ACCOUNT ||--o{ FOLLOW : follows
  BOUTIQUE ||--o{ FOLLOW : receives
  ROLE_ACCOUNT ||--o{ BOOKMARK : saves
  BOUTIQUE ||--o{ CONVERSATION : receives
  ROLE_ACCOUNT ||--o{ CONVERSATION : participates
```

- Separate account identities may share email/Google associations across roles. Releasing a Staff sign-in association must preserve foreign references to the old identity; an optional common storage directory does not collapse role accounts into one login identity.
- One Owner per boutique; one boutique per Owner. Staff identity and assignment history are separate from current access and reusable email associations.
- Catalog designs group identified pieces. Rental commitments and status belong to physical pieces/lines; a derived booking status also exists with its formula open.
- Boutique customer records cover both account holders and walk-ins. Optional Customer references and booking-link requests honor consent and local-record isolation; per panel direction (confirmed by Fegi 2026-10-20) the legacy `BOUTIQUE_CUSTOMERS` table is removed and walk-ins are kept in the role-based user table; field details and per-boutique isolation remain schema decisions.
- Charges are separate from actual payment/refund entries; correction history survives edits.
- Reviews reference the completed booking and public item, with returned-piece eligibility and one review per item/booking. They are not one independent review per physical piece.
- **ENUM value lists (all confirmed by Fegi 2026-10-27; in the chapter the values go in the field's Description cell in parentheses, the Data Type cell says only ENUM - Fegi 2026-10-28):** USER.role (Admin, Customer, Boutique Owner, Boutique Staff, Walk-in Customer); USER.status (Active, Archived, Suspended); REGISTRATION_DOCUMENT.document_type (DTI Business Name Registration Certificate, Mayor's/Business Permit, BIR Certificate of Registration); REGISTRATION_DOCUMENT.status (Pending, Approved, Rejected); BOUTIQUE.status (Pending, Rejected, Private, Public, Archived, Suspended); PAYMENT.entry_type (Payment, Refund); PAYMENT.status (Completed, Voided); STAFF.status (Active, Deactivated); ITEM.status (Public, Private, Archived); LINK_REQUEST.status (Pending, Approved, Rejected); BOOKING_ITEM.status (Scheduled, Ongoing, Returned, Cancelled); INVENTORY.status (Available, Rented, Under Repair, Archived). BOOKING keeps no status field (status stays per piece; overall status derived, formula open).
- Follows differ from bookmarks. One Customer–boutique conversation may discuss multiple catalog items/bookings. Registration documents and retained operational histories remain separately scoped.

## 8. Requirements to carry into Chapter 3

Future Analysis, diagrams, database, file structure, and program hierarchy must use Sections 3–7 consistently. In particular, represent role-account separation, release/reuse of Staff sign-in associations, Owner-only boutique publication and Owner/Staff item publication, catalog-to-piece grouping, consent requests, boutique-local customer records, derived booking status, booking-completion review eligibility, separate charges/payment history, and the expanded Customer AI boundary. The current six-flow handoff uses the saved Analysis wording; detailed reference-only rules remain subject to chapter alignment rather than being silently inserted into its stories.

Preserve boutique isolation and historical attribution. Read-only AI cannot create/change bookings, inventory, customer records, or money entries. Public discovery requires boutique approval and Owner-controlled boutique publication; Owner or Staff may publish the items. Technical security, retention, backup, performance targets, and final relational fields remain to be specified during the appropriate later revision stages.

## 9. Open details and decisions deliberately deferred

| Detail | Confirmed direction | Still open |
| --- | --- | --- |
| Overall booking status | Automatically derived from piece statuses | Exact aggregation/mixed-status rules; no precedence has been approved. |
| Follower notifications | Following is distinct from bookmarking and includes updates/notifications | Exact events/triggers and announcement behavior. |
| Sales reports | Owner-only descriptive sales report across four periods | Meaning of sales, exact metrics, calculations, and layouts. |
| Item-condition reports | Owner-only item-condition report | Current versus historical condition content and metrics. |
| Dashboard recommender | Separate from conversational Customer AI | Proposal (Fegi, 2026-10-27, not yet in the chapter): a bookmarked item leads to similar items by item details. Open: Guest fallback, similarity fields, algorithm detail, and evaluation. |
| Staff cap / ambiguous Boutique note | No fixed cap; separate Manage Boutique and Manage Inventory | Panel acceptance is not inferred; the original ambiguous wording is retained in the tracker. |
| Duplicate-ID validation | Validation/message requested by the panel | Which ID and workflow/form. |
| Database fields/types | Conceptual relationships above confirmed | Final entity names, phone format/length, field constraints, customization representation, and review relationships. |
| Registration documents | Three required document types and review confirmed | Storage, access logging, retention, and deletion. |
| Registration resubmission rule | Rejection includes a reason and permits resubmission (saved sources). Drafting decision in B1 v5 (2026-10-15, after Fegi said "Fix logic and gaps" to the compliance review): Register/correct-resubmit is allowed only when the Owner has no submission or the latest one was rejected; pending or approved submissions show a notice. | Not stated in the saved Chapter 3 wording; confirm if the panel or later chapters need a different rule (for example, correcting an approved boutique). The same draft removes 'notify Owner' wording (the reason shows on the next menu), keeps inventory private with the boutique, and shows an empty-list notice to Admin. |

Google sign-in for Customer/Owner and existing Staff accounts is now confirmed. It is no longer an unresolved product-intent question, although its implementation/activity flow is still pending.

## 10. Source basis and chapter alignment

- **Confirmed conversation, 2026-10-14:** Fegi confirmed the Use Case Diagram is finished and Customer has no Manage Inventory association. The Analysis in `REVISED CHAPTER 3.docx` (3.1, last saved 2026-10-12) was rechecked; its measurement fitting-aid attribution and Owner 'activity log' report wording need confirmation (see Status). The standalone Use Case PNG was re-exported from the unchanged master; no chapter, tracker, or master edits were made.
- **Confirmed conversation, 2026-10-13:** Fegi replaced the feature-based activity outline with six broader flows based on the saved Analysis paragraphs/capability lists, related actor grouping, general branches, brief validation, and returns to the relevant menus. Both Owner and Staff may publish/unpublish items; boutique publication stays Owner-controlled. This supersedes the earlier item-publication restriction. Staff publication is stated in the Inventory paragraph but not explicitly listed in Staff capabilities; that wording remains for later chapter alignment. No chapter, tracker, or drawing edits were authorized for the written-guide revision.
- **Confirmed conversation, 2026-10-07:** The project owner answered the detailed clarification rounds and confirmed the consolidated model and the memory/Markdown/tracker-only scope. These decisions supersede the older shared-account, single-garment, per-line review, discovery-only Customer AI, and mandatory item-thread assumptions.
- **Saved `post-proposal/REVISED CHAPTER 3.docx`:** The revamped Analysis was read as source evidence. It is unchanged by this task and is not fully aligned with the later clarification decisions. Exact differences are tracked in `RentIQue Status.md`; the existing diagrams and relational tables have not been validated as implementing this baseline.
- **`post-proposal/Comments_Tracker.docx`:** Analysis compliance is assessed from saved chapter wording, not discussion-only decisions. Twelve Analysis comments remain Yes and the dataset remains No. The unlimited-Staff Yes uses the project owner's adopted interpretation with a caveat; no panel acceptance is claimed.
- **`post-proposal/REVISED CHAPTER 1-2.docx`:** Existing verified context covers the system title, Bohol/Dress Dreams, role/document requirements and payment/delivery boundaries. It is preserved; cross-chapter alignment is a later review.
- **Original proposal:** Preserve `post-proposal/proposal-original/Copy of PROPOSAL_V2.gdoc` and other original sources. The shortcut is not a standalone chapter-text source.
- **Memory:** Hindsight recall/retention was unavailable in this session. Current sources and this confirmed discussion control; knowledge-vault and authorized native-memory notes are updated, with Hindsight retention pending.

## 11. Document formatting rules

Apply these rules to future chapter-document edits unless the user adds or changes an instruction:

- Use **Arial, 12 pt** for the document text, including body paragraphs and headings.
- Use **double line spacing (2.0)** for body paragraphs. Use **single line spacing (1.0)** for chapter/section titles and the immediate transition around them so headings do not create an unintended doubled gap. Resume double spacing with the body paragraph. Avoid stacking extra blank lines on top of the transition spacing.
- Hide the page header on the first page of each chapter. Continued chapter pages may show the running page header/page number.
- Set margins to **1.5 inches left** and **1 inch top, right, and bottom**.
- Justify body text.
- Continue the established bright-yellow change marking (`#FFF2CC`) for revised text.

### Format-only reference observations

The following observations come from the original proposal and two completed capstone PDFs. They inform layout only; their subject matter and system content are not used as requirements:

- The original proposal export uses US Letter pages and the requested 1.5-inch left/1-inch other margins in all four sections. Its document default is Arial 11 pt, while a sampled Google Docs toolbar selection displayed Arial 12 pt; completed-capstone body text also varies between 11 and 12 pt. Use the user's explicit Arial 12 pt rule rather than treating the references' font size as controlling.
- The original proposal has justified, double-spaced body paragraphs and single-spaced centered chapter-title paragraphs, but some numbered headings use inconsistent spacing/alignment. Future edits should use the explicit body-versus-heading rule above consistently.
- First-page header suppression is inconsistent across the proposal's four sections. In the two completed capstone PDFs inspected, chapter-opening pages omit the page header/page number and the following pages show the page number at the top right. Apply first-page suppression consistently at every chapter start.
- The completed capstones visually support the double-spaced, justified body and requested margin pattern. Their examples are layout references only, not content or font-size authorities.

## 12. Update 2026-10-16 - document verification placement (user-confirmed)
- Customers upload no documents. Owners use the Management System immediately after registering; the Admin has no registration step except suspension.
- Verification belongs only to Manage Boutique: the Owner applies by submitting the DTI, Mayor's/Business Permit and BIR documents; the Admin approves or rejects (reason, resubmission); approval verifies the boutique and lets the Owner publicize it on the Discovery Platform. Pending boutiques and inventory stay private.
- Writing rule: use case descriptions state strictly each actor's flow of actions in that use case; no cross-references such as "handled under Manage Boutique".
- Open: whether the Admin has any other account-level action beyond suspension.
- Open (2026-10-16): the Admin's lifting of a suspension is drawn in the Admin Accounts draft but not stated in Chapter 3 wording; confirm.

## 13. Update 2026-11-04 - chairman's post-proposal changes (user-confirmed)

- **Inactivity (new):** an account with no sign-in for 90 days gets a warning email; at 120 days the system sets it to **Inactive**. The Admin restores Inactive Boutique Owner accounts and the Boutique Owner restores Inactive Boutique Staff accounts. While an Owner is Inactive the boutique is hidden from Customers (and, as with suspension, Staff access is blocked). "Inactive" is separate from "Suspended" (violation) and "Deactivated" (Owner removed a Staff member). Measured with USER.last_sign_in_at; BOUTIQUE.updated_at was considered and rejected (it changes only on profile edits, does not cover Staff, and is reset by Admin actions).
- **Admin in every use case, view only:** Manage Accounts (view, suspend, restore, restore Inactive Owners), Manage Boutique (review registrations, view boutiques), Manage Inventory (view public listings), Manage Rentals (view public ratings and reviews), Manage Transactions (transaction counts per boutique, no amounts or Customer details), Generate Reports (count reports). A violation found anywhere is handled by account-level suspension, never by deleting the record. This keeps the boutique-isolation rule in Section 3.
- **Data model (ERD v6):** BODY_MEASUREMENT holds a Customer's height, bust, waist and hips (one row per Customer); STAFF is merged into USER (boutique_id, created_by and status, with Deactivated added); BOUTIQUE keeps only the address (no latitude/longitude); BOOKING.booking_date and BOOKMARKED_ITEM.boutique_id were removed as duplicates. This supersedes the STAFF_ASSIGNMENT / ROLE_ACCOUNT wording in the conceptual model in Section 7 for the chapter's physical tables.
- **Actor name:** "Admin (DTI IT staff)" replaces "Admin (DTI)" where the chapter names the DTI.
