# หมอกคราม · Mok Kram Coffee Farm

เว็บไซต์แนะนำไร่กาแฟบนดอยเชียงราย ทำด้วย WordPress และธีมที่เขียนเอง จุดเด่นคือถุงกาแฟ 3 มิติที่พาย้อนกลับไปดูที่มาเมื่อเลื่อนหน้าเว็บ จากถุง เป็นเมล็ดคั่ว สารกาแฟ ผลสุก จนถึงกิ่งบนต้น

*A demo website for a fictional coffee farm in Chiang Rai, Thailand, built with WordPress and a custom block theme.*

![หน้าแรก ถุงกาแฟกลางหมอกบนดอย และฉากเมล็ดกาแฟคั่ว](docs/preview.jpg)

> หมอกครามเป็นไร่สมมติ เว็บนี้เป็นตัวอย่างผลงาน ไม่ใช่ธุรกิจจริง

## ตอนนี้ทำถึงไหน

- [x] ระบบ WordPress ที่เปิดในเครื่องได้ด้วยคำสั่งเดียว
- [x] หน้าแรกพร้อมฉาก 3 มิติ แก้ข้อความและรูปได้จากหลังบ้าน
- [x] เมนูมือถือ และหน้าแบบอ่านปกติสำหรับเครื่องที่เปิด 3 มิติไม่ได้
- [ ] หน้าเกี่ยวกับเรา ผลผลิตและบริการ การผลิต และติดต่อเรา
- [ ] ภาษาไทยและอังกฤษ
- [ ] ฟอร์มติดต่อ ปุ่มโทร และปุ่ม LINE
- [ ] SEO พื้นฐาน

เมื่อเสร็จ เจ้าของเว็บจะแก้ข้อความ รูป ผลผลิต และข่าวเองได้จากหลังบ้าน โดยไม่ต้องแตะโค้ด

## ลองเปิดในเครื่อง

ต้องมี [Docker Desktop](https://www.docker.com/products/docker-desktop/) หรือ [OrbStack](https://orbstack.dev/) เปิดอยู่ก่อน

**1. ดาวน์โหลดโปรเจกต์**

```bash
git clone https://github.com/Crazymax007/mokkram-coffee.git
cd mokkram-coffee
```

**2. ตั้งรหัสฐานข้อมูล** คัดลอกไฟล์ตัวอย่าง แล้วเปิด `.env` เปลี่ยนรหัสเป็นของตัวเอง

```bash
cp .env.example .env
```

**3. เปิดระบบ** ครั้งแรกใช้เวลาหลายนาที เพราะต้องดาวน์โหลด WordPress และฐานข้อมูล

```bash
docker compose up -d
```

**4. ติดตั้ง WordPress** เข้า <http://localhost:8080> เลือกภาษา แล้วตั้งชื่อเว็บกับบัญชีผู้ดูแล

**5. เปิดใช้ธีม** ที่หลังบ้าน ไปที่ **รูปลักษณ์ → ธีม** แล้วเลือก **Mok Kram** ธีมจะสร้างหน้าแรกให้เอง แก้ได้ที่ **หน้า → หน้าแรก**

### ปิดระบบ

```bash
docker compose stop
```

ข้อมูลยังอยู่ครบ เปิดใหม่ด้วยคำสั่งในข้อ 3

> **ระวัง:** `docker compose down -v` จะลบเนื้อหาและรูปทั้งหมด

## ทำงานอย่างไร

```mermaid
flowchart LR
  A["เบราว์เซอร์<br>localhost:8080"] --> B["WordPress"]
  B --> C[("MariaDB<br>ข้อความและการตั้งค่า")]
  D["themes/mokkram<br>หน้าตาเว็บ"] --> B
```

repo นี้เก็บเฉพาะหน้าตาเว็บและการตั้งค่า ส่วนข้อความและรูปที่ใส่ผ่านหลังบ้านอยู่ใน Docker ของแต่ละเครื่อง คนที่โหลดไปจึงเริ่มจากเว็บเปล่า

| ที่อยู่ | คืออะไร |
|---|---|
| `themes/mokkram/theme.json` | สีและฟอนต์ของทั้งเว็บ แก้ที่นี่ที่เดียว |
| `themes/mokkram/patterns/` | เนื้อหาตั้งต้นของหน้าแรก ส่วนหัว และท้ายเว็บ |
| `themes/mokkram/assets/js/` | ฉาก 3 มิติ (three.js) และการเลื่อนไปตามลิงก์ |
| `compose.yaml` | ตั้งค่า WordPress และฐานข้อมูล |
| `.env.example` | ตัวอย่างไฟล์รหัสฐานข้อมูล |
| `docs/` | ภาพประกอบ README |

**ใช้:** WordPress 7.2 · PHP 8.4 · MariaDB 11.8 · Docker Compose · three.js 0.170

## ที่มาของภาพ

ภาพภูเขาใน `docs/preview.jpg` ดัดแปลงจาก [Phu Chi Fa (ภูชี้ฟ้า)](https://commons.wikimedia.org/wiki/File:Phu_Chi_Fa_(%E0%B8%A0%E0%B8%B9%E0%B8%8A%E0%B8%B5%E0%B9%89%E0%B8%9F%E0%B9%89%E0%B8%B2).jpg) โดย WizardofWisdom สัญญาอนุญาต [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/deed.th) โดยเพิ่มหมอก ข้อความ และถุงกาแฟ ภาพ `docs/preview.jpg` จึงใช้สัญญาอนุญาตเดียวกัน

ที่มาของภาพ ฟอนต์ และโค้ดภายนอกในธีมอยู่ใน [CREDITS.md](themes/mokkram/assets/images/CREDITS.md)
