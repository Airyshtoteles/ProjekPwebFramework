# UAT Checklist - Lapak Pedagang Desa Pangkalan

Date: 2026-06-29
Scope: Public, auth, admin, petugas, and pedagang workflows

## 1. Public Site

- [ ] Landing page loads without errors
- [ ] Catalog page loads and shows empty state or merchant cards
- [ ] Merchant detail page opens from catalog
- [ ] Slot map page loads and shows slot summary
- [ ] About page loads
- [ ] Navigation links work across public pages

## 2. Authentication

- [ ] Login page renders
- [ ] Login succeeds with valid credentials
- [ ] Login fails with invalid credentials
- [ ] Register page renders
- [ ] Register succeeds with valid merchant data
- [ ] Logout ends session
- [ ] Password change works for authenticated users

## 3. Admin Workflow

- [ ] Admin dashboard opens
- [ ] Admin can view pedagang list
- [ ] Admin can approve pedagang
- [ ] Admin can create, update, and delete slot lapak
- [ ] Admin can assign slot to pedagang
- [ ] Admin can create, update, and delete kategori
- [ ] Admin can view user management pages
- [ ] Admin can view pembayaran and verify/reject payments
- [ ] Admin can open laporan pages
- [ ] Admin can manage pengumuman
- [ ] Admin can update pengaturan
- [ ] Admin can view log aktivitas

## 4. Petugas Workflow

- [ ] Petugas dashboard opens
- [ ] Petugas can view pedagang list and detail
- [ ] Petugas can approve pedagang
- [ ] Petugas can assign slot lapak
- [ ] Petugas can record pembayaran
- [ ] Petugas can verify pembayaran
- [ ] Petugas can reject pembayaran with reason
- [ ] Petugas can view laporan and export data

## 5. Pedagang Workflow

- [ ] Pedagang dashboard opens
- [ ] Pedagang can view and update profil usaha
- [ ] Pedagang can upload and delete galeri foto
- [ ] Pedagang can see slot assignment status
- [ ] Pedagang can view riwayat pembayaran
- [ ] Pedagang can submit pembayaran via QRIS flow
- [ ] Pedagang can open payment detail pages

## 6. Data and Stability Checks

- [ ] Empty-state rendering works with no seed data
- [ ] Optional text fields accept blank values without crashing
- [ ] File upload validation blocks invalid files
- [ ] Access control blocks unauthorized roles
- [ ] Database migrations are available and consistent

## 7. Exit Criteria

- [ ] All critical user flows pass
- [ ] No 500 errors in core routes
- [ ] All automated tests pass
- [ ] No unresolved high-severity defects remain
