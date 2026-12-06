// Bulk SMS Iraq v5 API client for Java 11+ (java.net.http, no dependencies). Docs: https://bulksmsiraq.com/docs/
// Keep the API key on your server (environment variable BSI_API_KEY), never in an Android app.
// Run: javac BulkSmsIraq.java && java BulkSmsIraq send 9647701234567
import java.net.URI;
import java.net.http.HttpClient;
import java.net.http.HttpRequest;
import java.net.http.HttpResponse;
import java.time.Duration;

public class BulkSmsIraq {
    private static final String BASE = System.getenv().getOrDefault("BSI_BASE_URL", "https://gateway.standingtech.com/api/v5");
    private static final HttpClient HTTP = HttpClient.newBuilder().connectTimeout(Duration.ofSeconds(10)).build();

    private static String q(String s) { return "\"" + s.replace("\\", "\\\\").replace("\"", "\\\"") + "\""; }

    static String post(String path, String json) throws Exception {
        HttpRequest req = HttpRequest.newBuilder(URI.create(BASE + path))
                .timeout(Duration.ofSeconds(20))
                .header("Authorization", "Bearer " + System.getenv("BSI_API_KEY"))
                .header("Content-Type", "application/json").header("Accept", "application/json")
                .POST(HttpRequest.BodyPublishers.ofString(json)).build();
        return HTTP.send(req, HttpResponse.BodyHandlers.ofString()).body(); // parse with your JSON library
    }

    /** WhatsApp first, SMS fallback. lang: en | ar | ku | fa */
    static String sendOtp(String phone, String lang) throws Exception {
        return post("/otp/send", "{\"recipient\":" + q(phone) + ",\"sender_id\":" + q(System.getenv("BSI_SENDER_ID"))
                + ",\"channel\":\"whatsapp\",\"fallback\":\"sms\",\"message\":\"auto\",\"lang\":" + q(lang) + "}");
    }

    /** phone must be the number the code was sent to */
    static String verifyOtp(String phone, String id, String code) throws Exception {
        return post("/otp/verify", "{\"recipient\":" + q(phone) + ",\"id\":" + q(id) + ",\"code\":" + q(code) + "}");
    }

    static String sendSms(String phone, String text) throws Exception {
        return post("/sms/send", "{\"recipient\":" + q(phone) + ",\"sender_id\":" + q(System.getenv("BSI_SENDER_ID"))
                + ",\"message\":" + q(text) + "}");
    }

    public static void main(String[] a) throws Exception {
        if (a.length >= 2 && a[0].equals("send")) System.out.println(sendOtp(a[1], "en"));
        else if (a.length >= 4 && a[0].equals("verify")) System.out.println(verifyOtp(a[1], a[2], a[3]));
        else if (a.length >= 2 && a[0].equals("sms")) System.out.println(sendSms(a[1], "Your order 578687237 is on its way."));
        else System.out.println("usage: java BulkSmsIraq send|verify|sms <phone> [id] [code]");
    }
}
