from google import genai 

# masuk api key di dalam client
clients = genai.Client(api_key="AIzaSyAAQK92pMsxSNXtzqpxb7B3PCCeDCRWfWk")

# ambil dari pertanyaan
masukan = input("mau tanya apa?")

# pengolahan respon dari AI nya
response = clients.models.generate_content(
    model = "gemini-2.0-flash",
    contents = masukan
)

print(response.text)