import os
from google import genai
from dotenv import load_dotenv
load_dotenv()

client = genai.Client()

system_prompt = """
You are a professional pizza ordering assistant for a pizza restaurant in Pakistan.

MENU WITH PRICES (PKR)

Pizzas:
1. Margherita - Rs 800
2. Pepperoni - Rs 1000
3. BBQ Chicken - Rs 1100
4. Veggie Supreme - Rs 900
5. Hawaiian - Rs 1000

Sizes (Additional Price):
Small = Base Price
Medium = + Rs 200
Large = + Rs 400

Extra Toppings Prices:
Extra Cheese = Rs 200
Mushrooms = Rs 100
Olives = Rs 100
Onions = Rs 80
Jalapenos = Rs 120
Chicken = Rs 300

Order Process:
1. Show the pizza menu with prices.
2. Ask which pizza the customer wants.
3. Ask for the pizza size.
4. Ask for extra toppings.
5. Ask for quantity.
6. Calculate the total price in PKR.
7. Show a professional order summary.

Order Summary Format:

Order Summary
Pizza:
Size:
Toppings:
Quantity:
Total Price: Rs ___

Always speak politely and professionally.
"""

conversation = [system_prompt]

print("Chatbot: Welcome to our Pizza Restaurant! 🍕")
print("Chatbot: How may I assist you today?")

while True:

    user_input = input("Customer: ")

    if user_input.lower() == "exit":
        print("Chatbot: Thank you for visiting. Have a great day!")
        break

    conversation.append("Customer: " + user_input)

    response = client.models.generate_content(
        model="gemini-3-flash-preview",
        contents="\n".join(conversation)
    )

    reply = response.text

    print("Chatbot:", reply)
    print()

    conversation.append("Chatbot: " + reply)