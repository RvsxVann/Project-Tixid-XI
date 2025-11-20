# TODO: Fix AJAX Response Issue in Ticket Payment

## Steps to Complete:
- [x] Update `app/Http/Controllers/TicketController.php` to return JSON response in `ticketPayment` method with `ticket_id`.
- [x] Update `resources/views/schedule/order.blade.php` to fix template literal syntax in AJAX success callback.
- [x] Add missing `ticketPaymentPage` method in `TicketController.php` to display QR code after payment.
- [x] Create `resources/views/schedule/payment.blade.php` view to show QR code.
