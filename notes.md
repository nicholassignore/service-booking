Weiter mit bookings
php artisan make:model Booking -mfs

Die Spalten aus deiner Skizze, mit den Korrekturen von vorhin:

Spalte	Art
customer_id	Fremdschlüssel auf users
service_id	Fremdschlüssel auf services
assigned_staff_id	Fremdschlüssel auf users, darf leer sein
scheduled_at	Datum mit Uhrzeit
address	kurzer Text
notes	langer Text, darf leer sein
status	kurzer Text, Standard pending
price	ganze Zahl
payment_method	kurzer Text
payment_status	kurzer Text, Standard unpaid

Drei Hinweise dazu:

service_id: Die Kurzform foreignId('service_id')->constrained() reicht, weil Laravel aus dem Spaltennamen die Tabelle services ableitet.
customer_id und assigned_staff_id: Hier musst du Laravel die Tabelle nennen, weil es sie aus dem Namen nicht ableiten kann. Wie das geht, steht in der Doku unter „Migrations → Foreign Key Constraints“.
„Darf leer sein“: Der Zusatz dafür heißt nullable(). Bei einem Fremdschlüssel kommt es auf die Reihenfolge an: Er muss vor constrained() stehen.

Fertig, wenn php artisan migrate:fresh wieder ohne Fehler durchläuft. Gleich danach ergänzt du die dritte Migration für die role-Spalte:

php artisan make:migration add_role_to_users_table

Schick mir beide Dateien zusammen, dann sehe ich sie in einem Durchgang an.
