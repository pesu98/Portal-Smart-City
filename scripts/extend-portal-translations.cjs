const fs = require('node:fs');

const file = 'public/data/portal-copy-translations.json';
const entries = JSON.parse(fs.readFileSync(file, 'utf8'));
const raw = String.raw`
Portal copy|Kembali ke atas|Back to top
Portal copy|Baca lanjut|Read more
Portal copy|Lihat butiran|View details
Portal copy|Lihat inisiatif|View initiative
Portal copy|Lihat semua|View all
Portal copy|Papar semua|Show all
Portal copy|Tutup|Close
Portal copy|Kongsi|Share
Portal copy|Cetak|Print
Portal copy|Salin pautan|Copy link
Portal copy|Pautan telah disalin|Link copied
Portal copy|Carian|Search
Portal copy|Cari|Search
Portal copy|Tapis|Filter
Portal copy|Tetapkan semula|Reset
Portal copy|Semua domain|All domains
Portal copy|Semua tahun|All years
Portal copy|Semua kategori|All categories
Portal copy|Semua status|All statuses
Portal copy|Terbaru dahulu|Newest first
Portal copy|Terlama dahulu|Oldest first
Portal copy|Tiada rekod tersedia|No records available
Portal copy|Maklumat untuk tujuan demonstrasi sahaja.|Information is for demonstration purposes only.
Portal copy|Kandungan ini belum disahkan.|This content has not been verified.
Portal copy|Data belum tersedia|Data not available
Portal copy|Data sedang menunggu pengesahan|Data pending verification
Portal copy|Sedang dalam pengesahan|Under verification
Portal copy|Tahap penarafan|Rating level
Portal copy|Tahun penilaian|Evaluation year
Portal copy|Domain utama|Primary domain
Portal copy|Domain sekunder|Secondary domain
Portal copy|Domain|Domain
Portal copy|Kategori|Category
Portal copy|Kategori ISO|ISO category
Portal copy|Jabatan / agensi sumber|Source department / agency
Portal copy|Jabatan pelaksana|Implementing department
Portal copy|Jenis aktiviti|Activity type
Portal copy|Fasa pelaksanaan|Implementation phase
Portal copy|Tahun siap|Completion year
Portal copy|Status pelaksanaan|Implementation status
Portal copy|Pautan / platform|Link / platform
Portal copy|Kaitan indikator|Related indicators
Portal copy|Lihat domain|View domain
Portal copy|Inisiatif berkaitan|Related initiatives
Portal copy|Manfaat utama|Key benefits
Portal copy|Ciri utama|Key features
Portal copy|Objektif|Objectives
Portal copy|Fungsi|Functions
Portal copy|Gambaran keseluruhan inisiatif|Initiative overview
Portal copy|Butiran inisiatif|Initiative details
Portal copy|Dilaksanakan|Implemented
Portal copy|Sedang dilaksanakan|In progress
Portal copy|Belum dilaksanakan|Not yet implemented
Portal copy|Aktif|Active
Portal copy|Tidak aktif|Inactive
Portal copy|Paparan umum|Public view
Portal copy|Semua hak cipta terpelihara|All rights reserved
Portal copy|Bandar Raya Pintar, Mampan dan Sejahtera|A Smart, Sustainable and Prosperous City
Domains|Tadbir urus yang telus dan cekap untuk menyokong perkhidmatan awam.|Transparent and efficient governance to support public services.
Domains|Memacu inovasi dan peluang untuk perniagaan serta ekonomi tempatan.|Advancing innovation and opportunities for local businesses and the economy.
Domains|Mewujudkan kehidupan harian yang selesa, selamat dan inklusif.|Creating comfortable, safe and inclusive everyday living.
Domains|Memperkasa kemahiran, penyertaan dan kesejahteraan komuniti.|Strengthening community skills, participation and wellbeing.
Domains|Menyediakan pergerakan yang lebih mudah, cekap dan mampan.|Enabling easier, more efficient and sustainable mobility.
Domains|Melindungi alam sekitar dan mengurus sumber secara bertanggungjawab.|Protecting the environment and managing resources responsibly.
Domains|Membangunkan infrastruktur yang boleh dipercayai dan saling berhubung.|Developing reliable and connected infrastructure.
Ratings|Pelopor Bandar Pintar|Smart City Early Adopter
Ratings|Bandar Pintar Membangun|Developing Smart City
Ratings|Bandar Pintar Unggul|Leading Smart City
Ratings|Bandar Pintar Berwawasan|Visionary Smart City
Ratings|Pembangunan Pelan Induk Bandar Pintar|Smart City Master Plan Development
Ratings|Unit atau Jawatankuasa Bandar Pintar|Smart City Unit or Committee
Ratings|Pusat Arahan Awal atau Pusat Kawalan Mini|Initial Command Centre or Mini Control Centre
Ratings|Pematuhan Penunjuk MS ISO 37122:2019|Compliance with MS ISO 37122:2019 Indicators
Ratings|Pelan induk bandar pintar dibangunkan dan tersedia.|A smart city master plan has been developed and is in place.
Ratings|Unit atau jawatankuasa bandar pintar ditubuhkan dan beroperasi.|A smart city unit or committee has been established and is operating.
Ratings|Papan pemuka awal atau pusat arahan mini beroperasi.|An initial dashboard or mini command centre is in operation.
Ratings|Semua indikator yang diperlukan disahkan dengan bukti sokongan.|All required indicators are validated with supporting evidence.
Ratings|Dokumen pelan induk yang diluluskan|Approved master plan document
Ratings|Rekod kelulusan atau pengesahan|Approval or endorsement record
Ratings|Rekod perundingan pihak berkepentingan|Stakeholder consultation record
Ratings|Surat penubuhan atau terma rujukan|Establishment letter or terms of reference
Ratings|Senarai ahli dan peranan|List of members and roles
Ratings|Tangkapan skrin atau bukti tapak|Screenshots or site evidence
Ratings|Senarai sumber data|List of data sources
Ratings|Penerangan tentang cara ia digunakan|Description of how it is used
Ratings|Lembaran data indikator|Indicator data sheets
Ratings|Nota metodologi|Methodology notes
Ratings|Rekod pengesahan|Validation record
Ratings|Peratusan yang dipaparkan ialah ukuran, bukan skor pencapaian atau penyelesaian.|The displayed percentage is a measurement, not an achievement or completion score.
Ratings|Sasaran dan status pencapaian tidak dibekalkan untuk indikator ini.|Targets and achievement status are not provided for this indicator.
Ratings|Kriteria selesai|Criteria completed
Ratings|Indikator dicapai|Indicators achieved
Ratings|Indikator diperlukan|Required indicators
Ratings|Lihat penilaian Tahap 1|View Level 1 ratings
Ratings|Butiran keperluan akan disahkan.|Requirement details are pending confirmation.
Ratings|Tahap 2 telah dicapai.|Level 2 has been achieved.
Ratings|Penilaian MBIP bagi tahap ini masih menunggu pengesahan.|The MBIP assessment for this level is pending confirmation.
Indicator names|Perkhidmatan Bandar yang Boleh Dimohon Dalam Talian|City Services Requested Online
Indicator names|Penyerahan Elektronik|E-Submission
Indicator names|Bayaran Elektronik kepada Bandar|E-Payment to the City
Indicator names|Tempahan Dalam Talian (Kemudahan Rekreasi dan Sukan Awam)|Online Booking (Public Recreation & Sports Facilities)
Indicator names|Kamera Pengawasan Digital|Digital Surveillance Camera
Indicator names|Lampu Jalan Pintar (Sistem Prestasi)|Smart Streetlight (Performance System)
Indicator names|Lampu Jalan yang Dibaik Pulih / Baharu Dipasang|Refurbished / Newly Installed Street Lighting
Indicator names|Bayaran Parkir Elektronik|Parking E-Payment
Indicator names|Lampu Isyarat Pintar|Smart Traffic Light
Indicator names|Jalur Lebar Berkelajuan Tinggi|Fast Broadband
Indicator names|Perkhidmatan Bandar Data Terbuka|Open Data City Services
Indicator names|Peranti Pembelajaran Digital|Digital Learning Devices
Indicator names|Bangunan Awam yang Dibaik Pulih / Diubah Suai|Refurbished / Renovated Public Building
Indicator names|Meter Tenaga Pintar (Komersial dan Industri)|Smart Energy Meter (Komersial & Industri)
Indicator names|Bangunan Hijau|Green Building
Indicator names|Stesen Pemantauan Kualiti Udara Masa Nyata|Real Time Air Quality Monitoring Station
Indicator names|Lawatan Dalam Talian ke Data Terbuka Pihak Berkuasa Tempatan|Online Visit to Municipal Open Data
Indicator names|Masa Tindak Balas terhadap Aduan|Response Time to Complaints
Indicator names|Tempoh Infrastruktur ICT Tidak Berfungsi|IT Infra Downtime
Indicator names|Stesen Pengecasan Kenderaan Elektrik|EV Charging Station
Indicator names|Meter Tenaga Pintar (Kediaman / Domestik)|Smart Energy Meter (Rumah / Domestik)
Indicator names|Kebolehcapaian Bangunan untuk Orang Berkeperluan Khas|Building Accessible Special Needs
Indicator names|Belanjawan untuk Keperluan Khas|Budget for Special Need
Indicator names|Lintasan Pejalan Kaki dengan Isyarat|Pedestrian Crossing with Signals
Indicator names|Belanjawan untuk Merapatkan Jurang Digital|Budget for Bridging Digital Divide
Indicator names|Bangunan Berisiko Tinggi - Sijil Perakuan Bomba|High Risk Building - Fire Certificate
Indicator names|Nilai Ambang Indeks Jenayah|Crime Index Threshold Value
Indicator names|Sisa Plastik Dikitar Semula|Plastic Waste Recycled
Indicator names|Kenderaan Pengurusan Sisa dengan Sistem|Waste Vehicles with System
Indicator names|Zon Putih / Zon Mati Ketersambungan Telekomunikasi|White / Dead Zone on Telecommunication Connectivity
Indicator names|Liputan Ketersambungan Internet|Internet Connectivity Coverage
Indicator names|Mikromobiliti - Perkhidmatan Perkongsian|Micro Mobility - Sharing Services
Indicator names|Peta Jalan Masa Nyata|Real-Time Street Map
Indicator names|Penglibatan Penduduk dalam Proses Perancangan|Citizens Engaged in Planning Process
Indicator names|Kelulusan Permit (Purata Tempoh)|Permit Approval (Average Time)
Indicator terminology|Perkhidmatan|Services
Indicator terminology|permohonan|applications
Indicator terminology|transaksi|transactions
Indicator terminology|petak parkir|parking bays
Indicator terminology|lampu jalan|streetlights
Indicator terminology|penduduk|residents
Indicator terminology|pengguna|users
Indicator terminology|peranti|devices
Indicator terminology|pelajar|students
Indicator terminology|bangunan awam|public buildings
Indicator terminology|akaun|accounts
Indicator terminology|rumah|homes
Indicator terminology|stesen|stations
Indicator terminology|lawatan|visits
Indicator terminology|jam|hours
Indicator terminology|hari|days
Indicator terminology|aduan|complaints
Indicator terminology|kenderaan|vehicles
Indicator terminology|kawasan|area
Indicator terminology|lintasan|crossings
Indicator terminology|kes|cases
Indicator terminology|stesen per km²|stations per km²
Indicator terminology|lawatan per 100,000 penduduk|visits per 100,000 residents
Indicator terminology|purata jam per aduan|average hours per complaint
Indicator terminology|penglibatan per 100,000 penduduk|engagements per 100,000 residents
Indicator terminology|purata hari per permit|average days per permit
Indicator terminology|peranti per 1,000 pelajar|devices per 1,000 students
Indicator terminology|stesen per kenderaan EV|stations per EV
Indicator terminology|kenderaan per 100,000 penduduk|vehicles per 100,000 residents
Indicator terminology|liputan (%)|coverage (%)
Indicator terminology|numerator|numerator
Indicator terminology|denominator|denominator
Indicator terminology|Nilai dilaporkan|Reported value
Indicator terminology|Nilai dikira|Calculated value
Indicator terminology|Peratusan dikira|Calculated percentage
Indicator terminology|Peratusan dilaporkan|Reported percentage
Indicator terminology|Jabatan Teknologi Maklumat|Information Technology Department
Indicator terminology|Jabatan Kewangan|Finance Department
Indicator terminology|Jabatan Kejuruteraan|Engineering Department
Indicator terminology|Jabatan Bangunan|Building Department
Indicator terminology|Jabatan Penguatkuasa|Enforcement Department
Indicator terminology|Jabatan Pembangunan Masyarakat|Community Development Department
Indicator terminology|Jabatan Perancangan Pembangunan|Development Planning Department
Indicator terminology|Jabatan Penilaian & Pengurusan Harta|Valuation and Property Management Department
Indicator terminology|Jabatan Kesihatan Awam|Public Health Department
Indicator terminology|Unit Pusat Sehenti (OSC)|One Stop Centre Unit (OSC)
Indicator terminology|Unit Bandar Pintar|Smart City Unit
Indicator terminology|Jabatan Dalaman MBIP (pelbagai jabatan)|MBIP internal departments (various departments)
Indicator terminology|Jabatan Korporat & Perhubungan Awam|Corporate and Public Relations Department
Indicator terminology|Jabatan Bomba dan Penyelamat Malaysia Negeri Johor|Johor State Fire and Rescue Department
Indicator terminology|SKMM Negeri Johor|MCMC Johor State Office
Indicator terminology|Tenaga Nasional Berhad (TNB) Negeri Johor|Tenaga Nasional Berhad (TNB), Johor
Indicator terminology|Jabatan Pendidikan Negeri Johor|Johor State Education Department
Indicator descriptions|Peratusan perkhidmatan MBIP yang boleh diakses secara dalam talian (E2E).|Percentage of MBIP services that can be accessed online end to end (E2E).
Indicator descriptions|Peratusan permohonan permit pemajuan yang dikemukakan melalui sistem penyerahan elektronik (OSC 3.0 Plus).|Percentage of development permit applications submitted through the electronic submission system (OSC 3.0 Plus).
Indicator descriptions|Peratusan transaksi bayaran kepada MBIP yang dibuat secara elektronik (e-invois).|Percentage of payments to MBIP made electronically (e-invoice).
Indicator descriptions|Peratusan perkhidmatan sukan & rekreasi awam yang boleh ditempah secara atas talian.|Percentage of public sports and recreation services that can be booked online.
Indicator descriptions|Peratusan keluasan kawasan MBIP yang diliputi kamera pengawasan digital (CCTV + AI).|Percentage of the MBIP area covered by digital surveillance cameras (CCTV + AI).
Indicator descriptions|Peratusan lampu jalan yang dikawal oleh sistem pengurusan lampu pintar.|Percentage of streetlights controlled by a smart lighting management system.
Indicator descriptions|Peratusan lampu jalan cekap tenaga yang dibaik pulih dan baharu dipasang (kumulatif 2018-2025).|Percentage of energy-efficient streetlights refurbished and newly installed (cumulative 2018–2025).
Indicator descriptions|Peratusan petak parkir awam MBIP yang dilengkapi sistem pembayaran elektronik (ParkMax@Johor).|Percentage of MBIP public parking bays equipped with an electronic payment system (ParkMax@Johor).
Indicator descriptions|Peratusan lampu isyarat yang dilengkapi sistem pintar.|Percentage of traffic lights equipped with a smart system.
Indicator descriptions|Peratusan penduduk bandar yang mempunyai akses kepada jalur lebar berkelajuan tinggi (min. 256 kbit/s).|Percentage of urban residents with access to high-speed broadband (minimum 256 kbit/s).
Indicator descriptions|Peratusan kontrak perkhidmatan MBIP yang mempunyai dasar data terbuka.|Percentage of MBIP service contracts covered by an open data policy.
Indicator descriptions|Bilangan peranti pembelajaran digital dengan akses internet bagi setiap 1,000 pelajar sekolah rendah & menengah.|Number of internet-enabled digital learning devices per 1,000 primary and secondary school students.
Indicator descriptions|Peratusan keluasan bangunan awam yang memerlukan pengubahsuaian / pembaharuan.|Percentage of public building floor area requiring refurbishment or renovation.
Indicator descriptions|Peratusan akaun yang mempunyai meter tenaga pintar (slaid: Smart Energy Meter, kategori Energy).|Percentage of accounts with a smart energy meter (slide: Smart Energy Meter, Energy category).
Indicator descriptions|Peratusan bangunan baharu / diubah suai (5 tahun) yang memenuhi prinsip bangunan hijau.|Percentage of new or renovated buildings (within five years) that meet green building principles.
Indicator descriptions|Bilangan stesen pemantauan kualiti udara masa nyata bagi setiap km2.|Number of real-time air quality monitoring stations per km².
Indicator descriptions|Bilangan lawatan tahunan ke portal data terbuka bagi setiap 100,000 penduduk.|Number of annual visits to the open data portal per 100,000 residents.
Indicator descriptions|Purata masa tindak balas (jam) kepada aduan melalui sistem bukan kecemasan (SISPAA).|Average response time (hours) to complaints through the non-emergency system (SISPAA).
Indicator descriptions|Purata masa infrastruktur ICT MBIP tidak berfungsi / tidak dapat digunakan.|Average time MBIP ICT infrastructure is unavailable or unusable.
Indicator descriptions|Bilangan stesen pengecas EV bagi setiap kenderaan elektrik berdaftar.|Number of EV charging stations per registered electric vehicle.
Indicator descriptions|Peratusan rumah / akaun domestik yang mempunyai meter tenaga pintar.|Percentage of homes or domestic accounts with a smart energy meter.
Indicator descriptions|Peratusan bangunan awam yang boleh diakses oleh orang berkeperluan khas (OKU).|Percentage of public buildings accessible to persons with disabilities.
Indicator descriptions|Peratusan belanjawan MBIP untuk bantuan mobiliti, peranti dan teknologi bantuan kepada rakyat berkeperluan khas.|Percentage of the MBIP budget for mobility aids, devices and assistive technology for people with special needs.
Indicator descriptions|Peratusan lintasan pejalan kaki bertanda yang dilengkapi isyarat bukan visual (CCTV, sensor, lampu LED, bunyi).|Percentage of marked pedestrian crossings equipped with non-visual signals (CCTV, sensors, LED lights and sound).
Indicator descriptions|Peratusan belanjawan MBIP untuk program merapatkan jurang digital.|Percentage of the MBIP budget for programmes to bridge the digital divide.
Indicator descriptions|Peratusan bangunan berisiko tinggi yang mempunyai sijil perakuan bomba.|Percentage of high-risk buildings with a fire certificate.
Indicator descriptions|Kadar kes jenayah indeks bagi setiap 100,000 penduduk.|Number of index crime cases per 100,000 residents.
Indicator descriptions|Peratusan sisa plastik yang dikitar semula di kawasan MBIP.|Percentage of plastic waste recycled in the MBIP area.
Indicator descriptions|Peratusan kenderaan pengurusan sisa yang dilengkapi sistem / peranti pengurusan sisa pintar.|Percentage of waste management vehicles equipped with a smart waste management system or device.
Indicator descriptions|Peratusan kawasan MBIP yang berada dalam zon putih / titik mati (tiada liputan jalur lebar).|Percentage of the MBIP area within white zones or dead zones without broadband coverage.
Indicator descriptions|Peratusan kawasan MBIP yang diliputi ketersambungan internet (fiber / 4G / 5G / WiFi).|Percentage of the MBIP area with internet connectivity coverage (fibre / 4G / 5G / Wi-Fi).
Indicator descriptions|Bilangan kenderaan mikromobiliti perkongsian bagi setiap 100,000 penduduk.|Number of shared micromobility vehicles per 100,000 residents.
Indicator descriptions|Peratusan kawasan MBIP yang dipetakan dengan peta jalan interaktif masa nyata.|Percentage of the MBIP area mapped with an interactive real-time street map.
Indicator descriptions|Bilangan penglibatan komuniti dalam proses perancangan bagi setiap 100,000 penduduk.|Number of community engagements in planning processes per 100,000 residents.
Indicator descriptions|Purata masa (hari) bagi kelulusan permit pembinaan.|Average time (days) for building permit approval.
Indicator descriptions|Lawatan per 100,000 penduduk|Visits per 100,000 residents
Indicator descriptions|Purata jam per aduan|Average hours per complaint
Indicator descriptions|Penglibatan per 100,000 penduduk|Engagements per 100,000 residents
Indicator descriptions|Purata hari per permit|Average days per permit
Indicator descriptions|Peranti per 1,000 pelajar|Devices per 1,000 students
Indicator descriptions|Stesen per kenderaan EV|Stations per EV
Indicator descriptions|Kenderaan per 100,000 penduduk|Vehicles per 100,000 residents
Indicator descriptions|Jabatan Teknologi Maklumat|Information Technology Department
Indicator descriptions|Jabatan Kewangan|Finance Department
Indicator descriptions|Jabatan Kejuruteraan|Engineering Department
Indicator descriptions|Jabatan Bangunan|Building Department
Indicator descriptions|Jabatan Penguatkuasa|Enforcement Department
Indicator descriptions|Jabatan Pembangunan Masyarakat|Community Development Department
Indicator descriptions|Jabatan Perancangan Pembangunan|Development Planning Department
Indicator descriptions|Jabatan Penilaian & Pengurusan Harta|Valuation and Property Management Department
Indicator descriptions|Jabatan Kesihatan Awam|Public Health Department
Indicator descriptions|Unit Pusat Sehenti (OSC)|One Stop Centre Unit (OSC)
Indicator descriptions|Unit Bandar Pintar|Smart City Unit
Indicator descriptions|Jabatan Dalaman MBIP (pelbagai jabatan)|MBIP internal departments (various departments)
Indicator descriptions|Jabatan Korporat & Perhubungan Awam|Corporate and Public Relations Department
Indicator descriptions|Jabatan Bomba dan Penyelamat Malaysia Negeri Johor|Johor State Fire and Rescue Department
Indicator descriptions|SKMM Negeri Johor|MCMC Johor State Office
Indicator descriptions|SKMM / MCMC Pejabat Negeri Johor|MCMC Johor State Office
Indicator descriptions|Tenaga Nasional Berhad (TNB) Negeri Johor|Tenaga Nasional Berhad (TNB), Johor
Indicator descriptions|Jabatan Pendidikan Negeri Johor|Johor State Education Department
Initiative descriptions|Naik taraf IPCC sedia ada melalui integrasi platform data raya, sistem dan peranti pintar untuk pemantauan serta pengurusan bandar.|Upgrade the existing IPCC by integrating big-data platforms, systems and smart devices for city monitoring and management.
Initiative descriptions|Inisiatif ini menaik taraf IPCC sedia ada dengan mengintegrasikan pelbagai platform data raya, sistem dan peranti pintar bagi tujuan pemantauan dan pengurusan bandar yang berkesan. Skopnya merangkumi perkhidmatan perbandaran, penguatkuasaan, trafik, bencana alam, keselamatan dan kesihatan awam, serta tindak balas kecemasan awal dan pencegahan jenayah.|This initiative upgrades the existing IPCC by integrating big-data platforms, systems and smart devices for effective city monitoring and management. Its scope includes municipal services, enforcement, traffic, natural disasters, public safety and health, as well as early emergency response and crime prevention.
Initiative descriptions|Perkhidmatan Perbandaran|Municipal services
Initiative descriptions|Penguatkuasaan|Enforcement
Initiative descriptions|Pengurusan Trafik|Traffic management
Initiative descriptions|Pengurusan Bencana Alam|Natural disaster management
Initiative descriptions|Keselamatan dan Kesihatan Awam|Public safety and health
Initiative descriptions|Tindak Balas Kecemasan Awal dan Pencegahan Jenayah|Early emergency response and crime prevention
Initiative descriptions|Menyediakan platform komunikasi dan penyelarasan antara jabatan dan agensi.|Provide a communication and coordination platform for departments and agencies.
Initiative descriptions|Analitik Data untuk menganalisis trend dan pola dari data yang dikumpulkan.|Use data analytics to analyse trends and patterns in collected data.
Initiative descriptions|AI dan Machine Learning membuat suatu keputusan berdasarkan data/analisis data.|Use AI and machine learning to support decisions based on data and analysis.
Initiative descriptions|IBM Intelligent Operations Center integrasi dan pengurusan operasi bandar pintar.|Integrate and manage smart city operations through IBM Intelligent Operations Center.
Initiative descriptions|Mengambil kira spesifikasi teknologi AI dan piawaian keselamatan siber dalam perolehan ICT akan datang.|Consider AI technology specifications and cybersecurity standards in future ICT procurement.
Initiative descriptions|Platform peta dan data geospatial MBIP yang menyatukan data raya pelbagai agensi dan terbuka kepada orang awam.|MBIP mapping and geospatial data platform that brings together big data from multiple agencies and is open to the public.
Initiative descriptions|Naik taraf OneMAP MBIP dengan mengintegrasikan data raya daripada pelbagai agensi, mengambil kira platform data terbuka dan perkongsian data kepada agensi dan orang awam.|Upgrade OneMAP MBIP by integrating big data from multiple agencies and supporting open data and data sharing with agencies and the public.
Initiative descriptions|Medium integrasi & perkongsian data melalui API|A medium for data integration and sharing through APIs
Initiative descriptions|Medium pengumpulan & penyatuan data (Big Data Integration) daripada pelbagai sumber|A medium for collecting and consolidating data (big data integration) from various sources
Initiative descriptions|Platform Data Terbuka (Open Data)|Open Data platform
Initiative descriptions|MBIP diterima menyertai UNESCO Global Network of Learning Cities (GNLC) pada 4 Disember 2025.|MBIP was accepted into the UNESCO Global Network of Learning Cities (GNLC) on 4 December 2025.
Initiative descriptions|MBIP secara rasmi telah berjaya diterima menyertai UNESCO Global Network of Learning Cities (GNLC) bersama 72 bandar daripada 46 negara pada 4 Disember 2025.|On 4 December 2025, MBIP was officially accepted into the UNESCO Global Network of Learning Cities (GNLC), alongside 72 cities from 46 countries.
Initiative descriptions|Akses kepakaran & panduan UNESCO dalam merangka dasar, strategi & program pembelajaran sepanjang hayat|Access UNESCO expertise and guidance in developing lifelong learning policies, strategies and programmes
Initiative descriptions|Membangunkan program yang memperkukuh kapasiti masyarakat menghadapi perubahan teknologi & ekonomi|Develop programmes that strengthen the community’s capacity to respond to technological and economic change
Initiative descriptions|Bandar anggota GNLC bersama MBIP|GNLC member cities with MBIP
Initiative descriptions|Negara terlibat|Participating countries
Initiative descriptions|Transformasi pengurusan rekod dan fail konvensional kepada digital bersama Arkib Negara.|Transform conventional records and file management into digital processes in collaboration with the National Archives.
Initiative descriptions|Mengadakan kerjasama bersama Arkib Negara dan agensi bagi transformasi pengurusan rekod dan fail secara konvensional kepada digital.|Collaborate with the National Archives and agencies to transform conventional records and file management into digital processes.
Initiative descriptions|Penyelesaian pintar melalui sistem pengurusan rekod dan fail atas talian|A smart solution through an online records and file management system
Initiative descriptions|Naik taraf sistem e-Perolehan MBIP dengan platform data terbuka bagi tender dan sebut harga.|Upgrade MBIP’s e-Procurement system with an open data platform for tenders and quotations.
Initiative descriptions|Menaik taraf sistem e-Perolehan MBIP dengan mengambil kira platform data terbuka yang memaparkan maklumat tender dan sebut harga.|Upgrade MBIP’s e-Procurement system to include an open data platform displaying tender and quotation information.
Initiative descriptions|Senarai tender / sebut harga yang dijual|List of tenders / quotations issued
Initiative descriptions|Senarai petender / penyebut harga yang memperoleh tender / sebut harga|List of tenderers / quotation submitters awarded tenders / quotations
Initiative descriptions|Sistem permohonan pembaharuan lesen secara atas talian.|Online licence renewal application system.
Initiative descriptions|Sistem permohonan pembaharuan lesen secara atas talian kepada pengguna dengan paparan maklumat caj, pemberitahuan pembayaran dan pembatalan lesen.|An online licence renewal application system that displays fees, payment notifications and licence cancellation information.
Initiative descriptions|Caj pembaharuan lesen premis perniagaan dan iklan|Business premises and advertising licence renewal fees
Initiative descriptions|Pemberitahuan pembayaran secara atas talian|Online payment notification
Initiative descriptions|Pemberitahuan pembayaran atas talian|Online payment notification
Initiative descriptions|Maklumat pembatalan lesen|Licence cancellation information
Initiative descriptions|Karnival E-Sport sempena Majestic Johor Festival x Karnival Iskandar Puteri 2025.|E-Sport Carnival held as part of Majestic Johor Festival x Iskandar Puteri Carnival 2025.
Initiative descriptions|Menganjurkan Karnival E-Sport sempena Majestic Johor Festival x Karnival Iskandar Puteri 2025 pada 22 November 2025 di Dewan Utama MBIP.|Organised an E-Sport Carnival as part of Majestic Johor Festival x Iskandar Puteri Carnival 2025 on 22 November 2025 at the MBIP Main Hall.
Initiative descriptions|Kategori Terbuka|Open category
Initiative descriptions|Kategori Agensi Kerajaan|Government agency category
Initiative descriptions|Terbuka|Open
Initiative descriptions|Agensi Kerajaan|Government agency
Initiative descriptions|Program literasi untuk belia bersama Yayasan Penyayang Iskandar Puteri (YPIP) pada 23 Ogos 2025.|A youth literacy programme with Yayasan Penyayang Iskandar Puteri (YPIP) on 23 August 2025.
Initiative descriptions|Program dianjurkan bersama Yayasan Penyayang Iskandar Puteri (YPIP) bagi meningkatkan literasi dalam kalangan belia. Dilaksanakan di Auditorium MBIP pada 23 Ogos 2025 dengan penyertaan 3 buah sekolah.|Organised with Yayasan Penyayang Iskandar Puteri (YPIP) to improve literacy among young people. It was held at the MBIP Auditorium on 23 August 2025, with participation from three schools.
Initiative descriptions|Sekolah terlibat|Participating schools
Initiative descriptions|Lintasan pejalan kaki berelemen pintar di Taman Bukit Indah.|A pedestrian crossing with smart features at Taman Bukit Indah.
Initiative descriptions|Penyediaan lintasan pejalan kaki yang dilengkapi dengan elemen pintar bagi meningkatkan keselamatan dan efisiensi pejalan kaki dan pengguna jalan raya lain di Taman Bukit Indah.|A pedestrian crossing equipped with smart features to improve safety and efficiency for pedestrians and other road users at Taman Bukit Indah.
Initiative descriptions|Pengasingan laluan pejalan kaki dan bermotor|Separation of pedestrian and motor vehicle paths
Initiative descriptions|Penggunaan warna yang terang dan jelas|Use of bright, clear colours
Initiative descriptions|Penggunaan elemen buzzer dan push button|Use of buzzer and push-button features
Initiative descriptions|Warna terang dan jelas|Bright and clear colours
Initiative descriptions|Buzzer dan push button|Buzzer and push button
Initiative descriptions|Akses kepada sumber dan perkhidmatan maklumat berkualiti tinggi melalui perpustakaan digital.|Access to high-quality information resources and services through a digital library.
Initiative descriptions|Menyokong penyelidikan dan keperluan maklumat organisasi dengan menyediakan akses kepada sumber dan perkhidmatan maklumat berkualiti tinggi seiring dengan pembangunan teknologi masa kini.|Supports research and organisational information needs by providing access to high-quality information resources and services in line with current technological development.
Initiative descriptions|Kerjasama dengan U-Pustaka|Collaboration with U-Pustaka
Initiative descriptions|Kerjasama dengan Bursa Malaysia|Collaboration with Bursa Malaysia
Initiative descriptions|Kerjasama dengan Bank Negara Malaysia|Collaboration with Bank Negara Malaysia
Initiative descriptions|Papan maklumat digital interaktif untuk komuniti dan institusi pendidikan.|An interactive digital information board for communities and educational institutions.
Initiative descriptions|Digital Information Board dilaksanakan sebagai platform penyampaian maklumat digital yang lebih interaktif dan mudah diakses oleh komuniti. Menyokong agenda Bandar Pintar MBIP melalui peningkatan literasi digital serta penggunaan teknologi dalam penyebaran maklumat awam, khususnya di kawasan komuniti dan institusi pendidikan.|The Digital Information Board provides a more interactive and accessible platform for sharing information digitally with the community. It supports MBIP’s Smart City agenda by advancing digital literacy and the use of technology to share public information, particularly in communities and educational institutions.
Initiative descriptions|Hentian bas pintar (smart bus stop) di Taman Jaya, Skudai.|A smart bus stop at Taman Jaya, Skudai.
Initiative descriptions|Menaik taraf hentian bas kepada smart bus stop di Taman Jaya, Skudai dengan dilengkapi komponen pintar.|Upgrade the bus stop at Taman Jaya, Skudai to a smart bus stop with smart components.
Initiative descriptions|Maklumat masa nyata bas|Real-time bus information
Initiative descriptions|Sistem solar|Solar system
Initiative descriptions|Pengecas tanpa wayar|Wireless charger
Initiative descriptions|Dashboard maklumat bas masa nyata hasil kerjasama University of Glasgow dan UTM.|A real-time bus information dashboard developed in collaboration with the University of Glasgow and UTM.
Initiative descriptions|Inisiatif kerjasama pintar bersama University of Glasgow dan Universiti Teknologi Malaysia (UTM) bagi membolehkan pengguna mendapatkan maklumat perjalanan bas.|A smart collaboration initiative with the University of Glasgow and Universiti Teknologi Malaysia (UTM), enabling users to access bus travel information.
Initiative descriptions|Bas seterusnya akan tiba|Next bus arrival
Initiative descriptions|Anggaran masa ketibaan bas|Estimated bus arrival time
Initiative descriptions|Tempoh menunggu untuk bas berikutnya|Waiting time for the next bus
Initiative descriptions|Bengkel pemantapan mobiliti bersama Pengangkutan Awam Johor (PAJ) dan 2 SOP bas.|A mobility strengthening workshop with Pengangkutan Awam Johor (PAJ) and two bus SOPs.
Initiative descriptions|Satu bengkel pemantapan mobiliti bersama Pengangkutan Awam Johor (PAJ) telah dilaksanakan bagi membincangkan perancangan, pengurusan dan penyelenggaraan pengangkutan awam di kawasan MBIP. MBIP dan PAJ komited memastikan kemudahan awam yang berkesan dan efisien.|A mobility strengthening workshop was held with Pengangkutan Awam Johor (PAJ) to discuss the planning, management and maintenance of public transport in the MBIP area. MBIP and PAJ are committed to ensuring effective and efficient public transport services.
Initiative descriptions|SOP Pengubahan Laluan Bas Muafakat Johor|Muafakat Johor Bus Route Change SOP
Initiative descriptions|SOP Tuntutan Bayaran Perkhidmatan Bas Muafakat Johor|Muafakat Johor Bus Service Payment Claim SOP
Initiative descriptions|SOP yang dirangka|SOPs developed
Initiative descriptions|Dashboard inventori pokok dalam OneMAP MBIP (paparan peta interaktif).|A tree inventory dashboard in OneMAP MBIP (interactive map view).
Initiative descriptions|Dashboard dibangunkan dalam OneMAP MBIP bagi memudahkan pengurusan data pokok secara digital melalui paparan peta interaktif. Membantu MBIP merekod, menyemak dan memantau lokasi, jenis serta status pokok bagi menyokong penyelenggaraan landskap.|The dashboard is developed in OneMAP MBIP to support digital tree-data management through an interactive map. It helps MBIP record, review and monitor tree locations, types and status to support landscape maintenance.
Initiative descriptions|Rekod lokasi pokok|Tree location records
Initiative descriptions|Rekod jenis pokok|Tree type records
Initiative descriptions|Pemantauan status pokok|Tree status monitoring
Initiative descriptions|Smart Deep Collection System (SDCS) untuk memantau kepenuhan tong secara masa nyata.|Smart Deep Collection System (SDCS) for real-time monitoring of bin fill levels.
Initiative descriptions|Smart Deep Collection System (SDCS) dilaksanakan untuk membantu memantau tahap kepenuhan tong secara masa nyata, mengurangkan limpahan sisa serta menyokong kebersihan kawasan awam secara lebih sistematik.|Smart Deep Collection System (SDCS) helps monitor bin fill levels in real time, reduce waste overflow and support more systematic public-area cleanliness.
Initiative descriptions|Sensor IoT Pintar|Smart IoT sensor
Initiative descriptions|Dashboard Pintar|Smart dashboard
Initiative descriptions|Bengkel antara jabatan dalaman MBIP untuk memahami keperluan warga MBIP.|An interdepartmental MBIP workshop to understand the needs of MBIP staff.
Initiative descriptions|Mengadakan bengkel antara jabatan dalaman MBIP untuk memahami keperluan warga MBIP.|Conduct an interdepartmental workshop to understand the needs of MBIP staff.
Initiative descriptions|Bengkel Pemantapan Dokumentasi Iskandar Puteri Learning City|Iskandar Puteri Learning City Documentation Strengthening Workshop
Initiative descriptions|Bengkel Prospek Penerima Geran Komuniti Iskandar Puteri Rendah Karbon 6.0|Iskandar Puteri Low Carbon Community Grant Applicant Workshop 6.0
Initiative descriptions|Kumpulan kerja teknikal dengan SKMM dan industri komunikasi untuk sokongan Pelan Rangkaian 5G Negeri Johor.|A technical working group with MCMC and the communications industry supporting the Johor State 5G Network Plan.
Initiative descriptions|Berdasarkan laporan tahun 2023, 707 tapak struktur komunikasi sedia ada dan 192 tapak baharu dikenal pasti bagi menyokong Pelan Pelaksanaan Rangkaian 5G Negeri Johor. Ketersediaan 5G berpotensi memperkukuh perkhidmatan digital, pemantauan bandar pintar, penggunaan data masa nyata, sokongan kepada usahawan digital dan kualiti perkhidmatan kepada komuniti.|According to a 2023 report, 707 existing communications structure sites and 192 new sites were identified to support the Johor State 5G Network Implementation Plan. 5G availability may strengthen digital services, smart city monitoring, real-time data use, support for digital entrepreneurs and service quality for the community.
Initiative descriptions|707 tapak sedia ada|707 existing sites
Initiative descriptions|192 tapak baharu dikenal pasti|192 new sites identified
Initiative descriptions|Tapak struktur komunikasi sedia ada (laporan 2023)|Existing communications structure sites (2023 report)
Initiative descriptions|Tapak baharu dikenal pasti|New sites identified
Initiative descriptions|Lawatan kerja untuk menilai sistem teknologi yang boleh diadaptasi mengikut kerangka digitalisasi MBIP.|A working visit to assess technology systems that may be adapted to MBIP’s digitalisation framework.
Initiative descriptions|Lawatan kerja telah diadakan bagi menilai sistem teknologi yang dapat diadaptasi mengikut kerangka digitalisasi yang sesuai.|A working visit was held to assess technology systems that can be adapted to an appropriate digitalisation framework.
Initiative descriptions|Lesen Perniagaan Digital myPATIL di Majlis Perbandaran Manjung|myPATIL Digital Business Licence at Manjung Municipal Council
Initiative descriptions|Teknologi hijau dan integrasi alam semula jadi di Bandar Gamuda Cove|Green technology and integration of nature in Gamuda Cove township
Initiative descriptions|Pengurusan taman awam di Dewan Bandaraya Kuala Lumpur (Taman Botani Perdana)|Public park management at Kuala Lumpur City Hall (Perdana Botanical Gardens)
Initiative descriptions|Majlis Perbandaran Manjung (myPATIL)|Manjung Municipal Council (myPATIL)
Initiative descriptions|Dewan Bandaraya Kuala Lumpur (Taman Botani Perdana)|Kuala Lumpur City Hall (Perdana Botanical Gardens)
`;

const additions = raw.trim().split(/\r?\n/).map(line => {
  const first = line.indexOf('|');
  const second = line.indexOf('|', first + 1);
  return { category: line.slice(0, first), ms: line.slice(first + 1, second), en: line.slice(second + 1) };
});
const norm = value => String(value || '').trim().toLocaleLowerCase();
const enMap = new Map(), msMap = new Map();
for (const row of entries) {
  enMap.set(norm(row.en), norm(row.ms));
  msMap.set(norm(row.ms), norm(row.en));
}
let added = 0, skipped = 0, conflicts = 0;
for (const row of additions) {
  const en = norm(row.en), ms = norm(row.ms);
  if (!en || !ms || (enMap.has(en) && enMap.get(en) !== ms) || (msMap.has(ms) && msMap.get(ms) !== en)) {
    conflicts++; continue;
  }
  if (enMap.has(en) && msMap.has(ms)) { skipped++; continue; }
  entries.push(row); enMap.set(en, ms); msMap.set(ms, en); added++;
}
fs.writeFileSync(file, JSON.stringify(entries, null, 2) + '\n', 'utf8');
console.log(JSON.stringify({ added, skipped, conflicts, total: entries.length }, null, 2));
