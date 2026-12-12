
from vapi import Vapi

vapi = Vapi(token="cfd5d4cb-7e4f-4d44-a779-c6063ca713e3")

# List all assistants in your account
assistants = vapi.assistants.list()
for assistant in assistants:
    print(f"Assistant: {assistant.name} | ID: {assistant.id}")