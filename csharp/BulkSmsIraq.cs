// Bulk SMS Iraq v5 API client for .NET 6+ (System.Net.Http.Json). Docs: https://bulksmsiraq.com/docs/
// Keep the API key on your server (environment variable BSI_API_KEY), never in a mobile or desktop app.
using System.Net.Http.Headers;
using System.Net.Http.Json;
using System.Text.Json;

public sealed class BulkSmsIraq
{
    private readonly HttpClient _http;
    private readonly string _sender;

    public BulkSmsIraq(string apiKey, string senderId, string baseUrl = "https://gateway.standingtech.com/api/v5/")
    {
        _sender = senderId;
        _http = new HttpClient { BaseAddress = new Uri(baseUrl.TrimEnd('/') + "/"), Timeout = TimeSpan.FromSeconds(20) };
        _http.DefaultRequestHeaders.Authorization = new AuthenticationHeaderValue("Bearer", apiKey);
        _http.DefaultRequestHeaders.Accept.Add(new MediaTypeWithQualityHeaderValue("application/json"));
    }

    public static BulkSmsIraq FromEnv() => new(
        Environment.GetEnvironmentVariable("BSI_API_KEY") ?? "",
        Environment.GetEnvironmentVariable("BSI_SENDER_ID") ?? "",
        Environment.GetEnvironmentVariable("BSI_BASE_URL") ?? "https://gateway.standingtech.com/api/v5/");

    /// <summary>WhatsApp first, SMS fallback. lang: en | ar | ku | fa</summary>
    public Task<JsonElement> SendOtpAsync(string phone, string lang = "en") =>
        PostAsync("otp/send", new { recipient = phone, sender_id = _sender, channel = "whatsapp", fallback = "sms", message = "auto", lang });

    /// <summary>phone must be the number the code was sent to.</summary>
    public Task<JsonElement> VerifyOtpAsync(string phone, string id, string code) =>
        PostAsync("otp/verify", new { recipient = phone, id, code });

    public Task<JsonElement> SendSmsAsync(string phone, string text) =>
        PostAsync("sms/send", new { recipient = phone, sender_id = _sender, message = text });

    private async Task<JsonElement> PostAsync(string path, object body)
    {
        using var res = await _http.PostAsJsonAsync(path, body);
        return await res.Content.ReadFromJsonAsync<JsonElement>(); // check .GetProperty("status") == "success"
    }
}

// Example:
// var bsi = BulkSmsIraq.FromEnv();
// var sent = await bsi.SendOtpAsync("9647701234567", "ar");
// var id = sent.GetProperty("id").GetString();
// var ok = (await bsi.VerifyOtpAsync("9647701234567", id!, "482915")).GetProperty("status").GetString() == "success";
