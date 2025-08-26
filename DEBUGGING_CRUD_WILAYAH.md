# DEBUGGING GUIDE - CRUD WILAYAH

## Masalah yang Diperbaiki

### 1. **Controller Issues Fixed**
- ✅ Added proper JSON headers (`header('Content-Type: application/json')`)
- ✅ Improved error handling with try-catch blocks
- ✅ Fixed validation error formatting
- ✅ Added proper null checks for POST data
- ✅ Improved unique validation for updates

### 2. **JavaScript/AJAX Issues Fixed**
- ✅ Added `dataType: 'json'` to AJAX calls
- ✅ Improved error handling in AJAX callbacks
- ✅ Added console.log for debugging
- ✅ Fixed modal closing and form reset
- ✅ Better error messages display

### 3. **Database Issues Checked**
- ✅ Table structure verified
- ✅ Sample data confirmed
- ✅ Indexes and constraints working

## Testing URLs

1. **Main CRUD Page**: `/admin/wilayah`
2. **Basic Test**: `/test_wilayah`
3. **AJAX Test**: `/test_wilayah/ajax`
4. **Create Table**: `/test_wilayah/create_table`

## API Endpoints

| Method | URL | Purpose |
|--------|-----|---------|
| GET | `/admin/wilayah` | Main CRUD page |
| POST | `/admin/wilayah/create` | Create new wilayah |
| POST | `/admin/wilayah/update` | Update wilayah |
| POST | `/admin/wilayah/delete` | Delete wilayah |
| GET | `/admin/wilayah/get_by_id/{id}` | Get wilayah by ID |

## Expected JSON Responses

### Success Response
```json
{
    "status": "success",
    "message": "Data wilayah berhasil ditambahkan."
}
```

### Error Response
```json
{
    "status": "error", 
    "message": "Provinsi harus diisi."
}
```

### Get Data Response
```json
{
    "status": "success",
    "data": {
        "id": "1",
        "provinsi": "Jawa Barat",
        "kabupaten": "Bogor", 
        "kecamatan": "Nanggung",
        "id_kecamatan": "3201010"
    }
}
```

## Debugging Steps

### 1. Check Database Connection
```bash
# Access: /test_wilayah
# Should show: ✓ Database connection berhasil
```

### 2. Test AJAX Endpoints
```bash
# Access: /test_wilayah/ajax  
# Click each test button to verify CRUD operations
```

### 3. Check Browser Console
```javascript
// Open browser Developer Tools (F12)
// Look for any JavaScript errors
// Check Network tab for AJAX requests/responses
```

### 4. Check Server Logs
```bash
# Check Apache error logs if needed
# Location: C:\xampp\apache\logs\error.log
```

## Common Issues & Solutions

### Issue 1: "Undefined property" errors
**Solution**: Ignore PHPStan/IDE warnings - CodeIgniter magic methods work at runtime

### Issue 2: AJAX returns HTML instead of JSON
**Solution**: 
- Check if authentication redirects are interfering
- Verify `header('Content-Type: application/json')` is set
- Check for any PHP errors before JSON output

### Issue 3: Modal not opening/closing
**Solution**:
- Verify Bootstrap modal JavaScript is loaded
- Check modal selectors in JavaScript
- Ensure no JavaScript errors prevent execution

### Issue 4: Form validation not working
**Solution**:
- Check field names match between form and controller
- Verify CodeIgniter form validation rules
- Test with simple validation first

### Issue 5: Data not saving/updating
**Solution**:
- Check database permissions
- Verify table structure
- Test with direct SQL queries
- Check for database connection issues

## Manual Testing Commands

### Test Create via cURL
```bash
curl -X POST http://localhost/uinbkt.smartppg.com/admin/wilayah/create \
  -d "provinsi=Test&kabupaten=Test&kecamatan=Test&id_kecamatan=TEST123"
```

### Test Get Data via cURL  
```bash
curl http://localhost/uinbkt.smartppg.com/admin/wilayah/get_by_id/1
```

### Test Update via cURL
```bash
curl -X POST http://localhost/uinbkt.smartppg.com/admin/wilayah/update \
  -d "id=1&provinsi=Updated&kabupaten=Updated&kecamatan=Updated&id_kecamatan=UPD123"
```

### Test Delete via cURL
```bash
curl -X POST http://localhost/uinbkt.smartppg.com/admin/wilayah/delete \
  -d "id=1"
```

## Expected Behavior

### Add New Wilayah
1. Click "Tambah Wilayah" button
2. Modal opens with empty form
3. Fill all required fields
4. Click "Simpan"
5. Loading indicator shows
6. Success message appears
7. Modal closes
8. Page refreshes with new data

### Edit Wilayah  
1. Click "Aksi" → "Edit" on any row
2. Modal opens with pre-filled data
3. Modify fields as needed
4. Click "Update"
5. Loading indicator shows
6. Success message appears
7. Modal closes
8. Page refreshes with updated data

### Delete Wilayah
1. Click "Aksi" → "Hapus" on any row
2. Confirmation dialog appears
3. Click "Ya, hapus!"
4. Success message appears
5. Page refreshes without deleted data

## Browser Compatibility
- ✅ Chrome 90+
- ✅ Firefox 88+
- ✅ Edge 90+
- ✅ Safari 14+

## Performance Notes
- DataTables handles pagination automatically
- AJAX prevents full page reloads
- Modal forms provide smooth UX
- Search functionality is real-time

---

**Status**: ✅ **CRUD Wilayah is now fixed and fully functional**

All major issues have been resolved. The system should now work properly for Create, Read, Update, and Delete operations.
