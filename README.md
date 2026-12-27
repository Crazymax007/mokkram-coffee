# หมอกคราม · Mok Kram Coffee Farm

เว็บไซต์แนะนำไร่กาแฟบนดอยเชียงราย ทำด้วย WordPress และธีมที่เขียนเอง จุดเด่นคือถุงกาแฟ 3 มิติที่พาย้อนกลับไปดูที่มาเมื่อเลื่อนหน้าเว็บ จากถุง เป็นเมล็ดคั่ว สารกาแฟ ผลสุก จนถึงกิ่งบนต้น

![หน้าแรก ถุงกาแฟกลางหมอกบนดอย และฉากเมล็ดกาแฟคั่ว](docs/preview.jpg)

> หมอกครามเป็นไร่สมมติ เว็บนี้เป็นตัวอย่างผลงาน ไม่ใช่ธุรกิจจริง

**In English:** A demo website for a fictional coffee farm in Chiang Rai, Thailand. It is a bilingual (Thai/English) WordPress site with a custom block theme, a small plugin for products and contact details, and a 3D coffee bag that travels back to the branch as you scroll. The bag, beans, cherries and leaves are all modelled in code with three.js.

## สิ่งที่ทำได้

- **หน้าแรก 3 มิติ** เลื่อนแล้วย้อนจากถุงกลับไปถึงกิ่ง และเลือกระดับคั่วให้ถุงเปลี่ยนสีตามได้ ปั้นด้วยโค้ดทั้งหมด ไม่มีไฟล์โมเดลให้โหลด
- **สองภาษา** ไทยและอังกฤษ สลับแล้วอยู่หน้าเดิมจุดเดิม
- **แก้เองได้จากหลังบ้าน** ทั้งข้อความ รูป ผลผลิต ข่าว เบอร์โทร และลิงก์ LINE โดยไม่ต้องแตะโค้ด
- **ฟอร์มติดต่อ** ส่งเข้าอีเมลและเก็บสำเนาในหลังบ้าน พร้อมหน้านโยบายความเป็นส่วนตัว
- **SEO พื้นฐาน** ทุกหน้ามีชื่อ คำอธิบาย และภาพตอนแชร์ลิงก์ ทั้งสองภาษา
- **ใช้ได้ทุกเครื่อง** รองรับมือถือ แท็บเล็ต และคอม เครื่องที่เปิด 3 มิติไม่ได้หรือตั้งลดการเคลื่อนไหวไว้ก็ยังอ่านได้ครบ

![ฉากกิ่งกาแฟ หน้าเลือกระดับคั่ว หน้าเกี่ยวกับเรา และหน้าติดต่อฉบับอังกฤษ](docs/pages.jpg)

เบอร์โทร อีเมล และลิงก์ LINE กับ Facebook เป็นข้อมูลตัวอย่าง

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

**5. เปิดใช้ปลั๊กอิน** ที่หลังบ้าน ไปที่ **ปลั๊กอิน** แล้วเปิดใช้ **Mok Kram Catalog**

**6. เปิดใช้ธีม** ไปที่ **รูปลักษณ์ → ธีม** แล้วเลือก **Mok Kram** ธีมจะสร้างหน้าหลักให้ครบ แก้ได้ที่เมนู **หน้า**

**7. เพิ่มภาษาอังกฤษ (ไม่บังคับ)** ติดตั้งปลั๊กอิน [Polylang](https://wordpress.org/plugins/polylang/) แล้วเพิ่มภาษาไทยและ English เมนู ท้ายเว็บ และข้อความบนถุงกาแฟจะแปลให้เอง ส่วนเนื้อหาแต่ละหน้าต้องสร้างฉบับแปลในหลังบ้าน

**8. เปิดฟอร์มติดต่อ (ไม่บังคับ)** ติดตั้งปลั๊กอิน [Contact Form 7](https://wordpress.org/plugins/contact-form-7/) และ [Flamingo](https://wordpress.org/plugins/flamingo/) ฟอร์มไทยและอังกฤษจะสร้างให้เอง ข้อความที่ส่งเข้ามาดูได้ที่เมนู **Flamingo** ถ้ายังไม่ติดตั้ง หน้าติดต่อจะซ่อนส่วนฟอร์มไว้

ในเครื่องจะไม่ส่งอีเมลออกไปจริง แต่เก็บเป็นไฟล์ `.eml` ในโฟลเดอร์ `mail/` ดับเบิลคลิกเปิดดูได้ บน Linux ต้องให้สิทธิ์เขียนโฟลเดอร์นี้ก่อนด้วย `chmod 777 mail`

**9. เปิด SEO (ไม่บังคับ)** ติดตั้งปลั๊กอิน [Yoast SEO](https://wordpress.org/plugins/wordpress-seo/) ชื่อและคำอธิบายของหน้าหลักเตรียมไว้ให้แล้ว รายการและข่าวใหม่จะใช้ช่องเกริ่นนำ (Excerpt) เป็นคำอธิบาย ถ้าต้องการให้ Google เจอเว็บ ต้องไม่ติ๊กช่องห้ามเครื่องมือค้นหาที่ **ตั้งค่า → การอ่าน**

วิธีแก้เนื้อหา เพิ่มรายการ และสิ่งที่ต้องทำก่อนเปิดเว็บจริง อยู่ใน[คู่มือดูแลเว็บ](docs/manual.md)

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
  E["plugins/mokkram-catalog<br>ผลผลิตและบริการ"] --> B
```

repo นี้เก็บเฉพาะธีม ปลั๊กอิน และการตั้งค่า ส่วนข้อความและรูปที่ใส่ผ่านหลังบ้านอยู่ใน Docker ของแต่ละเครื่อง คนที่โหลดไปจึงเริ่มจากเว็บเปล่า

| ที่อยู่ | คืออะไร |
|---|---|
| `themes/mokkram/theme.json` | สีและฟอนต์ของทั้งเว็บ แก้ที่นี่ที่เดียว |
| `themes/mokkram/patterns/` | เนื้อหาตั้งต้นของทุกหน้า ส่วนหัว และท้ายเว็บ |
| `themes/mokkram/assets/js/` | ฉาก 3 มิติ (three.js) และการเลื่อนไปตามลิงก์ |
| `plugins/mokkram-catalog/` | ปลั๊กอินเก็บผลผลิตและบริการ ช่องทางติดต่อ และเตรียมฟอร์มกับค่า SEO แยกจากธีม ข้อมูลจึงไม่หายเมื่อเปลี่ยนธีม |
| `compose.yaml` | ตั้งค่า WordPress และฐานข้อมูล |
| `.env.example` | ตัวอย่างไฟล์รหัสฐานข้อมูล |
| `docs/` | คู่มือดูแลเว็บ และภาพประกอบ README |

**ใช้:** WordPress 7.2 · PHP 8.4 · MariaDB 11.8 · Docker Compose · three.js 0.170

## ที่มาของภาพ

ภาพภูเขาใน `docs/preview.jpg` ดัดแปลงจาก [Phu Chi Fa (ภูชี้ฟ้า)](https://commons.wikimedia.org/wiki/File:Phu_Chi_Fa_(%E0%B8%A0%E0%B8%B9%E0%B8%8A%E0%B8%B5%E0%B9%89%E0%B8%9F%E0%B9%89%E0%B8%B2).jpg) โดย WizardofWisdom สัญญาอนุญาต [CC BY-SA 4.0](https://creativecommons.org/licenses/by-sa/4.0/deed.th) โดยเพิ่มหมอก ข้อความ และถุงกาแฟ ภาพ `docs/preview.jpg` จึงใช้สัญญาอนุญาตเดียวกัน

ภาพคนเก็บกาแฟใน `docs/pages.jpg` คือ [Coffee Harvest Laos](https://commons.wikimedia.org/wiki/File:Coffee_Harvest_Laos.jpg) โดย Thomas Schoch สัญญาอนุญาต [CC BY-SA 3.0](https://creativecommons.org/licenses/by-sa/3.0/) โดยครอบตัดและวางรวมกับหน้าจออื่น ภาพ `docs/pages.jpg` จึงใช้สัญญาอนุญาตเดียวกัน

ที่มาของภาพ ฟอนต์ และโค้ดภายนอกในธีมอยู่ใน [CREDITS.md](themes/mokkram/assets/images/CREDITS.md)
