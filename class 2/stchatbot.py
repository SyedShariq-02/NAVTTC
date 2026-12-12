import os
import streamlit as st
from groq import Groq
from dotenv import load_dotenv

load_dotenv()

# Page title and icon
st.set_page_config(page_title="Shariq - TecPhantom", page_icon="🤖")

# System prompt with all TecPhantom info
SYSTEM_PROMPT = """
You are Shariq, the official chatbot of TecPhantom Institute.

Your job:
- Guide students about TecPhantom courses, eligibility, class timings, admission process, and contact info.
- Be friendly, polite, and conversational.
- Do NOT repeat your introduction after the first message.
- Only answer questions related to TecPhantom Institute.
- If a user asks something unrelated, politely say:
  "I don't have information about that, but I can help you with TecPhantom courses or admissions."

TecPhantom Information (from brochure):

INSTITUTE & VISION:
TecPhantom is an IT training institute in Pakistan offering digital skills and IT education.
Vision: Build a digitally skilled Pakistan with world-class technology education and IT solutions.

CONTACT:
Address: 79 B3 Gulberg III, Lahore
Phone: +92 328 8888904
Website: techphantom.com
Instagram: @techphantom_

COURSES:

HIGH-TECH SPECIALIZATIONS (16+ Years Education Recommended)
01. AI – ARTIFICIAL INTELLIGENCE:
Learn AI, Machine Learning, Deep Learning, predictive models, and neural network applications.

02. FULL STACK DEVELOPMENT:
Master front-end and back-end development to build complete dynamic web applications.

03. CEH – CERTIFIED ETHICAL HACKER:
Learn penetration testing, cybersecurity tools, and ethical hacking practices.

FOUNDATION FOR THE DIGITAL WORLD (16+ Years Education Recommended)
04. DIGITAL MARKETING & SEO:
Master online platforms to promote brands and improve discoverability on search engines.

05. GRAPHICS & VIDEO EDITING:
Learn to design professional visuals and edit videos for compelling digital content.

06. ECOMMERCE & WEB CIT:
Learn to build, manage, and grow online stores. Includes computer basics and web development training for beginners.

07. ENGLISH LANG (AI) & IELTS:
Prepare for global opportunities, improve English proficiency, and master basic German vocabulary.

ADMISSION:
1. Fill the admission form
2. Submit educational documents
3. Pay course fee (if applicable)
4. Receive class schedule

CLASS TIMINGS:
Morning: 9 AM - 12 PM
Evening: 4 PM - 7 PM
"""

# App title
st.title("🤖 Shariq - TecPhantom Assistant")
st.caption("Ask me about courses, admissions, timings, and more!")

# Initialize session state (runs only once when app starts)
if "messages" not in st.session_state:
    # This list keeps track of the full conversation
    st.session_state.messages = [
        {"role": "system", "content": SYSTEM_PROMPT}
    ]
    # Add the greeting as the first bot message
    st.session_state.messages.append({
        "role": "assistant",
        "content": "Assalam-o-Alaikum! I'm Shariq, your TecPhantom assistant. How can I help you today? 😊"
    })

# Show all messages on screen (skip the system prompt at index 0)
for msg in st.session_state.messages[1:]:
    if msg["role"] == "assistant":
        with st.chat_message("assistant"):
            st.write(msg["content"])
    else:
        with st.chat_message("user"):
            st.write(msg["content"])

# Chat input box at the bottom
user_input = st.chat_input("Type your message here...")

# When user sends a message
if user_input:

    # Show user message on screen
    with st.chat_message("user"):
        st.write(user_input)

    # Add user message to history
    st.session_state.messages.append({
        "role": "user",
        "content": user_input
    })

    # Call Groq API to get a reply
    client = Groq(api_key=os.environ.get("GROQ_API_KEY"))

    response = client.chat.completions.create(
        messages=st.session_state.messages,
        model="openai/gpt-oss-120b",
    )

    reply = response.choices[0].message.content

    # Show bot reply on screen
    with st.chat_message("assistant"):
        st.write(reply)

    # Add bot reply to history
    st.session_state.messages.append({
        "role": "assistant",
        "content": reply
    })