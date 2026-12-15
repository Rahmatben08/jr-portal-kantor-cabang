# Lembar Rekapitulasi & Formula Perhitungan Skor SUS

- **Kode Dokumen:** UAT-REKAP-SUS-2026
- **Penyusun:** Ghali Rahmat Ben Bela
- **Status Data:** **Format Templat Bersih (Tanpa Rekayasa Angka Responden)**
- **Metode:** Standar Formula John Brooke (1996)

---

## 1. Rumus Matematis Perhitungan Skor SUS

Skor System Usability Scale dihitung melalui transformasi skor respons Likert (skala 1 sampai 5) dengan ketentuan:
1. **Untuk Pertanyaan Bernomor Ganjil (Q1, Q3, Q5, Q7, Q9 - Pernyataan Positif):**
   $$\text{Skor Kontribusi} = \text{Nilai Jawaban} - 1$$
2. **Untuk Pertanyaan Bernomor Genap (Q2, Q4, Q6, Q8, Q10 - Pernyataan Negatif):**
   $$\text{Skor Kontribusi} = 5 - \text{Nilai Jawaban}$$
3. **Skor Individual Responden:**
   $$\text{Skor SUS Responden} = \left( \sum_{i=1}^{10} \text{Skor Kontribusi}_i \right) \times 2,5$$
   *(Rentang nilai skor individual adalah 0 hingga 100)*.
4. **Rata-rata Skor SUS Keseluruhan Sistem:**
   $$\overline{\text{SUS}} = \frac{1}{N} \sum_{k=1}^{N} \text{Skor SUS Responden}_k$$

---

## 2. Kategori Interpretasi Skor SUS (rangkuman praktisi berdasarkan Sauro & Lewis, 2016; rentang penerimaan mengacu pada Bangor et al., 2008)

| Rentang Skor SUS | Tingkat Penerimaan (*Acceptability*) | Skala Penilaian (*Grade Scale*) | Kategori Penilaian Sifat (*Adjective Rating*) |
| :---: | :---: | :---: | :---: |
| **>= 80,3** | Acceptable (Dapat Diterima) | A | Excellent (Luar Biasa) / Best Imaginable |
| **68,0 – 80,2** | Acceptable (Dapat Diterima) | B | Good (Baik) |
| **51,0 – 67,9** | Marginal (Batas Ragu-ragu) | C | OK / Fair (Cukup) |
| **< 51,0** | Not Acceptable (Ditolak) | F | Poor (Buruk) / Worst Imaginable |

*Catatan: Rata-rata industri umum (*benchmark*) untuk sistem web publik adalah skor **68,0** (Sauro, 2011; Sauro & Lewis, 2016). Tabel ini adalah pita ringkas, bukan kurva lengkap Sauro & Lewis (2016) maupun skala absolut Bangor et al. (2008). Batas 80,3 dan 68,0 mengikuti tabel ringkasan praktisi; rata-rata referensi 68,0 berasal dari analisis Sauro (2011) dan Sauro & Lewis (2016).*

---

## 3. Matriks Rekapitulasi Jawaban Responden (Templat Bersih)

*Petunjuk: Isikan nilai mentah (1–5) dari kuesioner fisik/digital responden nyata pada tabel di bawah ini saat sesi evaluasi lapangan dilaksanakan:*

| Responden ID | Q1 | Q2 | Q3 | Q4 | Q5 | Q6 | Q7 | Q8 | Q9 | Q10 | Total Skor Kontribusi | Skor SUS Akhir (x 2.5) | Grade | Keterangan |
| :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: | :---: |
| **R-01** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-02** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-03** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-04** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-05** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-06** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-07** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-08** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-09** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-10** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-11** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-12** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-13** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-14** | | | | | | | | | | | | | | *(Menunggu Responden)* |
| **R-15** | | | | | | | | | | | | | | *(Menunggu Responden)* |

---

## 4. Rekapitulasi Akhir Hasil UAT

*(Diisi setelah seluruh baris responden terisi data riil)*

- **Total Responden ($N$):** ______ Orang
- **Rata-rata Skor SUS Keseluruhan ($\overline{\text{SUS}}$):** ______ / 100
- **Grade Scale:** [ ] A   [ ] B   [ ] C   [ ] D   [ ] F
- **Tingkat Penerimaan:** [ ] Acceptable   [ ] Marginal   [ ] Not Acceptable
- **Adjective Rating:** [ ] Excellent   [ ] Good   [ ] OK   [ ] Poor
- **Tingkat Keberhasilan Tugas (*Completion Rate*):** ______ %
- **Rata-rata Waktu Tugas (*Mean Time on Task*):** ______ Detik