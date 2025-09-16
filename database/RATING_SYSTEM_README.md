# Rating System for Online Food Delivery Services

## Overview
This enhancement adds a rating system to the contact form where customers can rate the online food delivery services from 1 to 5 stars.

## Features
- **5-Star Rating System**: Customers can rate services from 1 (Poor) to 5 (Excellent)
- **Visual Feedback**: Interactive star rating with hover effects and animations
- **Admin Panel Integration**: Ratings are displayed in the admin panel's customer messages section
- **Database Storage**: Ratings are stored in the `contact_messages` table

## Database Changes
The `contact_messages` table now includes a `rating` column:
```sql
ALTER TABLE `contact_messages` 
ADD COLUMN `rating` varchar(10) NOT NULL DEFAULT '0' 
AFTER `message`;
```

## Rating Scale
- **5 Stars**: Excellent - Outstanding service!
- **4 Stars**: Very Good - Great experience!
- **3 Stars**: Good - Satisfactory service
- **2 Stars**: Fair - Room for improvement
- **1 Star**: Poor - Needs significant improvement

## Files Modified
1. **`app/Views/contact.php`** - Added rating form and styling
2. **`public/contact_submit.php`** - Updated to handle rating submission
3. **`public/admin/menu.php`** - Added rating display in admin panel
4. **`database/add_rating_to_contact_messages.sql`** - Database migration script

## Implementation Details
- Rating is required field in the contact form
- Stars are interactive with hover effects and animations
- Rating validation ensures only values 1-5 are accepted
- Admin panel shows visual star representation and text description
- Responsive design for mobile and desktop

## Usage
1. Customers fill out the contact form and must provide a rating
2. Rating is stored with the message in the database
3. Admins can view ratings in the customer messages section
4. Ratings help identify areas for service improvement

## Technical Notes
- Uses CSS animations for star interactions
- JavaScript handles rating selection and form validation
- Database automatically adds rating column if missing
- Backward compatible with existing contact messages
