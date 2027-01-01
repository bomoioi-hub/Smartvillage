/*
 * Contoh ESP32 dengan sensor DHT22 untuk Smart Village AI.
 * Pustaka: "DHT sensor library" (Adafruit) dan "Adafruit Unified Sensor".
 * Sambungan: DATA ke GPIO 4, VCC ke 3V3, GND ke GND, resistor 10 kOhm antara DATA dan VCC.
 *
 * Isi berkas rahasia.h (jangan diunggah ke Git):
 *   #define WIFI_NAMA  "..."
 *   #define WIFI_SANDI "..."
 *   #define SV_URL     "http://192.168.1.10/smart-village/api/iot/v1/telemetri"
 *   #define SV_ID      "SENSOR-01"
 *   #define SV_TOKEN   "token dari menu Smart IoT"
 *
 * Contoh ini belum dicoba pada papan sungguhan oleh penulisnya.
 */
#include <DHT.h>
#include <HTTPClient.h>
#include <WiFi.h>
#include "rahasia.h"

DHT dht(4, DHT22);
unsigned long jedaDetik = 300;

void sambung() {
  if (WiFi.status() == WL_CONNECTED) return;
  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_NAMA, WIFI_SANDI);
  for (int i = 0; i < 40 && WiFi.status() != WL_CONNECTED; i++) delay(500);
}

void setup() {
  Serial.begin(115200);
  dht.begin();
}

void loop() {
  sambung();
  float suhu = dht.readTemperature(), lembap = dht.readHumidity();
  if (isnan(suhu) || isnan(lembap)) {
    // Nilai gagal baca tidak dikirim supaya tidak tercatat sebagai pengukuran.
    Serial.println("Sensor tidak terbaca");
    delay(10000);
    return;
  }
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    http.begin(SV_URL);
    http.addHeader("Content-Type", "application/json");
    http.addHeader("Accept", "application/json");
    http.addHeader("X-Device-Id", SV_ID);
    http.addHeader("X-Device-Token", SV_TOKEN);
    String isi = "{\"firmware\":\"esp32-dht22-1.1\",\"data\":{\"suhu\":" + String(suhu, 2) + ",\"kelembapan\":" + String(lembap, 2) + "}}";
    Serial.printf("HTTP %d\n", http.POST(isi));
    http.end();
  }
  delay(jedaDetik * 1000UL);
}
