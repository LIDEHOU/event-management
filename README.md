# Event Management API

A Laravel API for managing events and their attendees. Events can be listed and viewed publicly; creating, updating, or deleting events requires a Sanctum token. Attendee lists and details are public, while registering for or removing an attendee requires authentication.

## API

Routes use the `/api` prefix.

| Method | Endpoint | Access | Purpose |
| --- | --- | --- | --- |
| `POST` | `/login` | Public | Exchange email and password for an API token |
| `POST` | `/logout` | Token | Revoke the signed-in user's tokens |
| `GET` | `/user` | Token | Return the signed-in user |
| `GET` | `/events` | Public | List events, newest first, with pagination |
| `GET` | `/events/{event}` | Public | View an event |
| `POST` | `/events` | Token | Create an event for the signed-in user |
| `PUT` / `PATCH` | `/events/{event}` | Token | Update only the supplied event fields |
| `DELETE` | `/events/{event}` | Token | Delete an event |
| `GET` | `/events/{event}/attendees` | Public | List an event's attendees, newest first, with pagination |
| `GET` | `/events/{event}/attendees/{attendee}` | Public | View an attendee |
| `POST` | `/events/{event}/attendees` | Token | Register the signed-in user for an event |
| `DELETE` | `/events/{event}/attendees/{attendee}` | Token | Remove an attendee |

Send the token returned by `/login` as a bearer token on protected requests. Personal access tokens expire after 24 hours; first-party sessions are not affected by this setting. Event endpoints accept an optional comma-separated `include` query parameter. Supported relation names are `user`, `attendees`, and `attendees.user`; attendee endpoints support `user`. Only exact names listed in `include` are loaded.

`POST /api/login` accepts a JSON object with required `email` and `password` fields. On success, the response contains the plain-text token in a `token` field.

Event and attendee write routes are limited to 60 requests per minute per authenticated user.

Paginated event and attendee lists use the `page` query parameter and return 15 items per page by default.

### Event fields

| Field | Create | Update | Validation |
| --- | --- | --- | --- |
| `name` | Required | Optional | String, up to 255 characters |
| `description` | Optional | Optional | String or `null` |
| `start_time` | Required | Optional | Date |
| `end_time` | Required | Optional | Date; must follow `start_time` when both are supplied |

The authenticated user is assigned as the event owner when an event is created.

## Event reminders

The `app:send-event-reminders` command queues email notifications for attendees of events starting within the next 24 hours. The scheduler runs this command daily. A queue worker and a working mail configuration are needed to deliver the queued emails.

## Local setup

Install the PHP and Node.js dependencies, configure `.env` for your database and mailer, then run the Laravel migrations. Start the application and frontend asset watcher with `composer run dev`; this also starts the queue listener and log viewer.

## License

This project uses the MIT license declared in `composer.json`.
