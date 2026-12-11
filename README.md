# Help Desk System - Permissions Documentation

## Overview

This system uses a role-based access control (RBAC) model with three defined roles. Permissions are enforced through Laravel Policies, Middleware, and Blade `@can` directives.

---

## Roles

### 1. Admin (`admin`)
**Full system access.** Can manage all entities and perform all operations.

| Category | Permissions |
|---|---|
| **Users** | View, create, edit, suspend/reactivate any user (cannot suspend own account) |
| **Categories** | View, create, edit, delete any category |
| **Tickets** | View all tickets, create, edit, delete any ticket |
| **Ticket Operations** | Take, reassign, manage (status/priority), close, reopen any ticket |
| **Comments** | View all comments, add public comments and internal notes |
| **Attachments** | View, download all attachments |

---

### 2. Support Technical (`soporte_tecnico`)
**Ticket management and user support.** Can handle assigned tickets and unassigned tickets.

| Category | Permissions |
|---|---|
| **Users** | View user list and details (no edit/suspend access) |
| **Categories** | View only (no create/edit/delete) |
| **Tickets** | View all tickets; create tickets; edit tickets they can view; take unassigned unclosed tickets; reassign tickets to agents; manage status/priority; close own resolved tickets |
| **Ticket Operations** | Take, reassign, manage, close (own resolved), reopen (own resolved/closed) |
| **Comments** | Add public comments; add internal notes; view all comments |
| **Attachments** | View, download attachments on tickets they can access |

---

### 3. Collaborator (`colaborador`)
**Limited access - only their own tickets and resources.**

| Category | Permissions |
|---|---|
| **Users** | View own profile only (no edit) |
| **Categories** | View only (no create/edit/delete) |
| **Tickets** | View only their own tickets; create tickets; edit own tickets; close ticket when resolved; reopen own closed/resolved tickets |
| **Ticket Operations** | Close own resolved ticket; reopen own closed/resolved ticket |
| **Comments** | Add public comments on own tickets; cannot add internal notes |
| **Attachments** | View, download attachments on own tickets |

---

## Permission Enforcement

### Laravel Policies

Key policies define fine-grained control:

- **`App\Policies\TicketPolicy`**: Controls all ticket operations
  - `viewAny()`: admin, soporte_tecnico, colaborador can list tickets
  - `view()`: role-based visibility (admin full, soporte_tecnico assigned/unassigned, colaborador own only)
  - `create()`: all roles can create tickets
  - `comment()`: admin, soporte_tecnico, or ticket creator
  - `commentInternally()`: admin or soporte_tecnico only
  - `take()`: admin or soporte_tecnico on unclosed, unassigned tickets
  - `reassign()`: admin or soporte_tecnico
  - `manage()`: admin or soporte_tecnico for status/priority changes
  - `closeAsCreator()`: colaborador on their own resolved tickets
  - `reopenAsCreator()`: colaborador on their own resolved/closed tickets
  - `update()`: admin full, soporte_tecnico with view permission
  - `delete()`: admin only

- **`App\Policies\CategoryPolicy`**: Only admin can manage categories

- **`App\Policies\TicketCommentPolicy`**: Filters internal notes visibility; collaborator never sees internal notes

### Middleware

- **`EnsureHasRole`**: Protects routes requiring specific roles (e.g., `role:admin`, `role:soporte_tecnico`)
- **`EnsureUserIsActive`**: Closes session if user is suspended

### Blade Directives

`@can('operation', $resource)` checks are used throughout views to conditionally show/hide actions:

- `@can('update', $ticket)` - Edit button
- `@can('delete', $ticket)` - Delete button
- `@can('take', $ticket)` - "Take ticket" button
- `@can('reassign', $ticket)` - Reassignment form
- `@can('manage', $ticket)` - Management form (status/priority)
- `@can('comment', $ticket)` - Comment form visibility
- `@can('commentInternally', $ticket)` - Internal note checkbox
- `@can('closeAsCreator', $ticket)` - Close button for creators
- `@can('reopenAsCreator', $ticket)` - Reopen button for creators

---

## Role-Based UI Behavior

### Users Index (`usuarios/index.blade.php`)
- **Admin**: Sees all users with suspend/reactivate buttons (except own account)
- **Soporte Técnico**: Sees user list but no action buttons
- **Colaborador**: Sees own profile only, no action buttons

### Tickets Index (`tickets/index.blade.php`)
- **Admin**: Sees all tickets, all actions available, can assign to any agent
- **Soporte Técnico**: Sees tickets assigned to them + unassigned; can take unassigned tickets, reassign, manage, comment internally
- **Colaborador**: Sees only their own tickets; can only comment, close/resolve own tickets when resolved, reopen own closed tickets

### Ticket Detail (`tickets/index.blade.php` - per ticket)
- **Admin**: All management operations, all comment types, all actions
- **Soporte Técnico**: Take, reassign, manage, internal comments, but some creator-only actions hidden
- **Colaborador**: Only their own ticket operations (close if resolved, reopen if closed), public comments only, no internal notes

### Category Management
- Only **admin** sees category management UI (create, edit, delete)
- **Soporte técnico** and **colaborador** see categories as read-only in ticket filters

---

## Summary Table

| Operation | Admin | Soporte Técnico | Colaborador |
|---|---|---|---|
| View all tickets | ✅ | ✅ (own + unassigned) | ✅ (own only) |
| Create ticket | ✅ | ✅ | ✅ |
| Edit ticket | ✅ | ✅ (own + assigned) | ✅ (own only) |
| Delete ticket | ✅ | ❌ | ❌ |
| Take unassigned ticket | ✅ | ✅ | ❌ |
| Reassign ticket | ✅ | ✅ | ❌ |
| Manage status/priority | ✅ | ✅ | ❌ |
| Close own resolved ticket | ✅ | ✅ | ✅ |
| Reopen own closed/resolved | ✅ | ✅ | ✅ |
| Add public comment | ✅ | ✅ | ✅ (own tickets) |
| Add internal note | ✅ | ✅ | ❌ |
| Suspend user | ✅ (not own) | ❌ | ❌ |
| View internal notes | ✅ | ✅ | ❌ |
| Download attachments | ✅ | ✅ (own tickets) | ✅ (own tickets) |
</summary>

---

## Technical Notes

- **Role slugs**: `admin`, `soporte_tecnico`, `colaborador`
- **User model method**: `hasRole($slug)` checks role matching; `isAdmin()` is a convenience method
- **All authorization flows through Policies**: Blade `@can` and controller `$this->authorize()` both use Policy methods
- **Category access is more restrictive**: Only admin can create/edit/delete categories
- **Comments have dual policy**: `comment()` for public, `commentInternally()` for internal notes - separate by role
- **Ticket operations gate**: `take`, `reassign`, `manage` require admin or soporte_tecnico role
- **Creator privileges**: `closeAsCreator` and `reopenAsCreator` are exclusively for `colaborador` on their own tickets

---