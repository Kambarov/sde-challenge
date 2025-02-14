Hi Shoakrom,

welcome to our small coding challenge.  
This challenge is meant to be a small exercise to show us how you would solve a problem.  
The idea behind this is to see how you'd act as an engineer to develop an application.  

It is intended that some pieces may be missing from the challenge.

Have fun with it. We're looking forward to your solution.

---

# SDE Challenge \- Focus Backend

*Disclaimer: We don’t expect you to design a perfect solution, be reasonable and see it as an entry point to show us how you would solve this challenge. There are plenty of ways to solve it and each of it can be a valid solution, depending on the context of the problem surrounding*  
*So don’t freak out if you are unsure, just do it and be able to defend it when we invite you to the next call.*

For the challenge, spend no more than a couple of hours/days, but it’s really up to you, we expect the challenge to show us how you address a topic.

**Preamble**  
The code you will produce should be based on the Laravel framework. (At least Laravel 10, preferably Laravel 11)  
If you have worked with tests, you can include them into the challenge.  
We would like to see how you would solve the challenge in a way that we can judge your coding skills, feel free to show off a little bit.

## Challenge

- We ask you to create a small backend API service which allows a registered user to share a 240 length message associated with a specific tag (category).

- Those messages can be read by any user/consumer of the API, so please implement a message listing, which accepts several tags or/and date:time or/and users to show the messages.

- The message owner can edit/delete their own messages.

It’s intended that not all information is given, therefore please feel free to fill the gaps your self and go as far as you want.

***Important: We will use php8.2 to run the service, please share all requirements to run it locally. Or include a docker setup if you're using it.***

## Bonus question

How would you solve a very high demand on reads (Scalability)?

How would you ensure that an external service (API) your application is using won't break our application on unforeseen updates on the external system?

*Please send your answers as a comment to your Merge Request for this Challenge.*

Good luck\!