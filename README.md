# DevWorks

A software developer and client portal made with Laravel and Vue.

## Features

- Allow clients to make, edit, and delete project requests
- Allow software developers to self-assign those requests for work projects
- Admin features like assigning the software developer and admin roles to users
- Allow clients to add reviews to software developer profiles
- Allow software developers to add testimonials to their own profiles
- Allow developers and clients to view and update progress on projects?

## Pages

- Login
- Registration
- Update Profile
- View Profile
- Create Project Request
- Project Request List
- Home
- Dashboard?

## Database Schema

**Users:**

- ID
- First Name
- Middle Name
- Last Name
- Email
- Username
- Password
- Role (client, software developer, and admin)
- Pay rate/price range?
- Skills
- Goals
- Profile picture
- Price/Pay range/rate

**Requests:**

- ID
- Client User ID
- Software Developer User ID
- Project Request Title
- Project Request Description
- Price/pay range/rate

**Testimonials:**

- ID
- Client User ID
- Software Developer User ID
- Testimonial Message

**Reviews:**

- ID
- Client User ID
- Software Developer User ID
- Review Message
- Review Rating
