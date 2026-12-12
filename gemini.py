# "AIzaSyB2NNkMMvGqB4tWV-64k3aXI7cLaW3VRBI"
from google import genai

# The client gets the API key from the environment variable `GEMINI_API_KEY`.
client = genai.Client(api_key="AIzaSyB2NNkMMvGqB4tWV-64k3aXI7cLaW3VRBI")

response = client.models.generate_content(
    model="gemini-3-flash-preview", contents="give python hello world code"
)
print(response.text)