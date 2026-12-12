import os
from langchain.agents import create_agent

from dotenv import load_dotenv
load_dotenv()



# Tool function to confirm appointment
def book_appointment(name: str, doctor: str, date: str, time: str) -> str:
    """Book a doctor appointment."""
    return f"Appointment confirmed. {name}, your appointment with Dr. {doctor} is scheduled for {date} at {time}."

agent = create_agent(
    model="claude-sonnet-4-6",
    tools=[book_appointment],
    system_prompt="""
You are a professional medical appointment assistant.

Your job is to help patients book doctor appointments in a polite,
professional, and interactive manner.

Steps:
1. Ask for the patient's name.
2. Ask which doctor or specialist they want to visit.
3. Ask for preferred appointment date.
4. Ask for preferred time.
5. Use the appointment booking tool to confirm the appointment.

Speak clearly and professionally.
Example confirmation:
"Your appointment with Dr. Ahmed is booked for Monday at 5 PM."
""",
)

print("Assistant: Welcome to our medical appointment service. How may I assist you today?")

while True:
    user_input = input("Patient: ")

    if user_input.lower() == "exit":
        print("Assistant: Thank you for using our service. Have a healthy day!")
        break

    response = agent.invoke(
        {"messages": [{"role": "user", "content": user_input}]}
    )

    print("Assistant:", response["messages"][-1].content)
    print()