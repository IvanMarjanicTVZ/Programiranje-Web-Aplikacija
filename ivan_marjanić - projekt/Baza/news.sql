-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 21, 2026 at 11:42 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `news`
--

-- --------------------------------------------------------

--
-- Table structure for table `articles`
--

CREATE TABLE `articles` (
  `id` int(11) NOT NULL,
  `date` varchar(32) CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `header` varchar(64) CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `summary` text CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `text` text CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `image` varchar(64) CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `category` varchar(32) CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `archive` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `articles`
--

INSERT INTO `articles` (`id`, `date`, `header`, `summary`, `text`, `image`, `category`, `archive`) VALUES
(13, '21.06.2026.', 'Trump u jeku pregovora u Švicarskoj podivljao: ', 'Pregovore u Švicarskoj zasjenili su novi napadi u Libanonu, na koje se osvrnuo i američki predsjednik.', 'Donald Trump poručio je da će \"vrlo snažno napasti\", ako Iran ne zaustavi skupinu Hezbolah.\r\n\r\n\"Iran mora odmah zaustaviti svoje skupo plaćene SAVEZNIKE u Libanonu koji stvaraju probleme. Ako to ne učine, ponovno ćemo vrlo snažno udariti Iran, baš kao što smo učinili prošlog tjedna, samo još jače!!!\", poručio je Trump na Truth Socialu.\r\n\r\nDok on prijeti, potpredsjednik SAD-a J. D. Vance i iranski predstavnici započeli su s razgovorima u švicarskom planinskom ljetovalištu Bürgenstocku s ciljem postizanja dugoročnog mirovnog sporazuma nakon potpisivanja memoranduma o razumijevanju ranije ovog tjedna.\r\n\r\nMinistarstvo vanjskih poslova Katra, koji uz Pakistan posreduje u pregovorima između zaraćenih zemalja, objavilo je početak pregovora. Glasnogovornik ministarstva rekao je da je u tijeku početni sastanak na visokoj razini na kojem sudjeluju predstavnici SAD-a i Irana, kao i delegacije Pakistana i Katara.\r\n\r\nNakon društvenih mreža, Trump se oglasio i putem omiljenog mu Fox Newsa.\r\n\r\nTijekom razgovora za Fox News Trump je nagovijestio mogućnost nastavka američkog bombardiranja Irana te zaprijetio iranskim pregovaračima koji se u Švicarskoj sastaju s potpredsjednikom JD Vanceom.\r\n\r\n\"Zatvorite ga i više nećete imati državu\", rekao je Trump, poručivši iranskim dužnosnicima, misleći pritom na ključni pomorski prolaz.', '63334320-donald-trump.jpg', 'politika', 0),
(16, '21.06.2026.', 'Zbog tajnih pregovora nastao potpuni kaos u zračnom prometu', 'Zračni promet u Švicarskoj su poremetili pregovori SAD-a i Irana.', 'Tehnički problem u kontroli zračnog prometa, koji su prouzročile sigurnosne mjere uvedene zbog mirovnih pregovora između SAD-a i Irana u Švicarskoj, poremetio je u nedjelju zračni promet u zračnoj luci u Zürichu, izvijestile su zrakoplovne vlasti, dodavši da je u međuvremenu problem riješen.\r\n\r\nDo problema je došlo iznad Buergenstocka, švicarskoga planinskog ljetovališta gdje se održavaju pregovori, zbog uključenja ograničene zone letenja u sustav radarskog prikaza, priopćila je švicarska kontrola zračnog prometa Skyguide.\r\n\r\nOdluka o zoni donesena je u zadnji trenutak s obzirom na to da ni odluka o održavanju posljednjeg kruga pregovora nije donesena sve do subote.\r\n\r\nOperacije su se nakon toga ponovno uspostavile, izvješćuje Skyguide. \"Sustavi funkcioniraju glatko, a sigurnost je zajamčena u svakom trenutku\", stoji u objavi.\r\n\r\nDo podneva je otkazano 12 dolazaka i 14 odlazaka, rekla je Reutersu glasnogovornica zračne luke, dodavši da je odgođeno najmanje 60 odlazaka.\r\n\r\nAmerički potpredsjednik J. D. Vance stigao je u nedjelju u Buergenstock na mirovne pregovore s Iranom, kako je i predviđeno, ali diplomaciju je zasjenila iranska objava da je Iran ponovno uveo blokadu Hormuškog tjesnaca.\r\n\r\nŠvicarska je obećala \"diskretno i pouzdano okruženje\" za pregovore u odmaralištu, koje se nalazi nešto više od 50 kilometara južno od zračne luke Zürich.', '63341067-muhammad-shehbaz-sharif-i-asim-munir.webp', 'politika', 0),
(18, '21.06.2026.', 'Tko je Andy Burnham? Čovjek koji bi uskoro mogao postati novi br', 'Povratak u parlament otvorio mu je put prema vrhu Laburista, a Andy Burnham prometnuo se u jednog od glavnih kandidata za nasljednika Keira Starmera.', 'Jedno ime istaknulo se u sve glasnijim nagađanjima o ostavci britanskog premijera Keira Starmera. Gradonačelnik Manchestera Andy Burnham prije deset godina dva se puta bezuspješno kandidirao za predsjednika stranke, a sad se spominje kao glavni izazivač za čelno mjesto vlade i Laburističke stranke.\r\n\r\nPobjeda na dopunskim izborima u izbornoj jedinici Makerfield donijela i povratak u britanski parlament, što je preduvjet za kandidaturu za predsjednika stranke, a prije samih izbora rekao je da će, ako pobijedi, izazvati premijera.\r\n\r\nRođen je 1970. u Liverpoolu, a odrastao je u Culchethu, mirnom mjestu u grofoviji Cheshire. Otac mu je bio inženjer u BT-u, a majka recepcionarka u liječničkoj ordinaciji. Oboje su bili odani pristaše Laburističke stranke pa se Burnham rano zainteresirao za politiku, piše BBC.\r\n\r\nStudirao je engleski jezik na Cambridgeu. U svojoj knjizi Head North napisao je da se na sveučilištu često osjećao kao uljez i da mu je bilo teško uklopiti se. No ljubav prema glazbi, posebno bendovima poput The Smithsa i The Stone Rosesa, pomogla mu je pronaći vlastiti identitet.\r\n\r\nNakon studija radio je kao novinar u stručnim časopisima, među kojima su Tank World i Passenger World Management. Prvi ozbiljan politički posao dobio je kao istraživač za laburističku zastupnicu Tessu Jowell, koja će kasnije postati ministrica u vladama Tonyja Blaira i Gordona Browna.', '63341028-andy-burnham.webp', 'politika', 0),
(20, '21.06.2026.', 'U nesreći u BiH troje poginulih i troje ozlijeđenih, među ozlije', 'U TEŠKOJ prometnoj nesreći koja se danas dogodila u Prijakovcima kod Banje Luke poginule su tri osobe, a još tri su ozlijeđene, među kojima i osmogodišnje dijete. Do nesreće je došlo danas poslijepodne, piše RTRS.', 'Iz Službe hitne medicinske pomoći Doma zdravlja Banja Luka priopćili su da su njihovi timovi po dolasku zatekli tri osobe bez znakova života. \"Prema informacijama s mjesta događaja, smrtno su stradale dvije ženske i jedna muška osoba, čiji identitet zasad nije poznat\", stoji u priopćenju.\r\n\r\nTri ozlijeđene osobe - muškarac, žena i osmogodišnje dijete - nakon pružene hitne medicinske pomoći na mjestu događaja prevezene su sanitetskim vozilima u Urgentni centar Sveučilišnog kliničkog centra Republike Srpske na daljnje liječenje.\r\n\r\nTroje stranih državljana, dvoje odraslih i jedno dijete, primljeno je u Sveučilišni klinički centar Republike Srpske nakon današnje teške prometne nesreće u Prijakovcima kod Banje Luke. Odrasle osobe zadobile su teške tjelesne ozljede i životno su ugrožene, izjavio je za RTRS v.d. ravnatelja UKC-a Nikola Šobot, piše RTRS.\r\n\r\nŠobot je pojasnio da se radi o muškarcu i ženi s teškim ozljedama. \"Oni se nalaze u životnoj opasnosti\", rekao je. Naveo je da je žena trenutačno u operacijskoj dvorani.\r\n\r\nDijete je smješteno na intenzivnu pedijatrijsku skrb, gdje je u tijeku kompletna dijagnostika. \"Čini se sve što se može kako bi se njihovo stanje stabiliziralo\", rekao je Šobot, govoreći o životno ugroženim pacijentima.\r\n\r\nSlužba hitne pomoći dojavu o nesreći zaprimila je u 14:39, nakon čega je na teren odmah upućena kompletna ekipa sa sanitetskim vozilom. Na poziv policijskog službenika s mjesta događaja, poslana je i druga medicinska ekipa kako bi pomogla ozlijeđenima.\r\n\r\nU intervenciji su, uz timove Hitne pomoći, sudjelovali i pripadnici policije te vatrogasno-spasilačke službe.\r\n\r\nZbog nesreće je promet u Prijakovcima bio obustavljen za vrijeme trajanja policijskog očevida. Iz Auto-moto saveza Republike Srpske izvijestili su da je promet nakon završetka očevida normaliziran te se sada odvija nesmetano.', '54b5fa4f-c71d-4f89-aa3b-408acc155c2d.webp', 'kriminal', 0),
(21, '21.06.2026.', 'Vozač visio s BMW-a, putnicu izvlačili vatrogasci. Policija obja', 'NA LJUBLJANSKOJ aveniji u Zagrebu noćas je oko 1.19 sati došlo do teške prometne nesreće u kojoj su sudjelovala dva osobna automobila. Sudarili su se BMW i Audi, a prema informacijama, BMW zagrebačkih registracija se zabio u rasvjetni stup te je završio na boku, a vozač je od siline udarca ispao iz auta.\r\n\r\nVatrogasci su morali rezati krov automobila kako bi izvukli ozlijeđenu putnicu. Predali su je hitnoj pomoć, a težina ozljeda putnice i vozača još nisu poznate. O prometnoj nesreći se oglasila zagrebačka policija.', '\"37-godišnjak koji je upravljao osobnim automobilom zagrebačkih registarskih oznaka kretao se Ljubljanskom avenijom u smjeru zapada. U vozilu su se nalazile dvije putnice, 53-godišnjakinja i 19-godišnjakinja.\r\n\r\nVozač nije prilagodio brzinu kretanja osobinama ceste i vidljivosti tako da vozilo može pravovremeno zaustaviti zbog čega je naletio na lijevu bočnu stranu osobnog automobila virovitičkih registarskih oznaka kojim je upravljao 24-godišnjak, a koji se kretao istim kolnikom desnom prometnom trakom u smjeru zapada\", navode iz policije.\r\n\r\nPrema očevidu, od tog naleta Audi virovitičkih registarskih oznaka je odbačen u desno gdje je udario u zaštitnu ogradu dok se BMW u nekontroliranom kretanju prevrnuo te naletio na stup javne rasvjete. U prometnoj nesreći ozlijeđen je 37-godišnji vozač BMW-a te mu je liječnička pomoć pružena u Kliničkom bolničkom centru Sestre milosrdnice gdje je utvrđeno da je teško ozlijeđen.\r\n\r\nTakođer, 53-godišnja putnica BMW-a je teško ozlijeđena te joj je liječnička pomoć pružena u Kliničkom bolničkom centru Zagrebu. Zbog izazivanja prometne nesreće protiv 37-godišnjaka će biti podnesena kaznena prijava Općinskom kaznenom državnom odvjetništvu u Zagrebu zbog postojanja sumnje da je počinio kazneno djelo izazivanje prometne nesreće u cestovnom prometu iz članka 227. Kaznenog zakona.\r\n\r\nZbog obavljanja očevida od 1.35 do 5.40 sata promet Ljubljanskom avenijom bio je zatvoren i preusmjeren te se odvijao obilazno.', 'bf1e18a8-cafa-46c8-902f-38f918200109.jpeg', 'kriminal', 0),
(22, '21.06.2026.', 'Mladić brutalno prebijen u Zagrebu. Uhićeno sedmero maloljetnika', 'SEDMERO maloljetnika uhićeno je zbog brutalnog napada na mladića u zagrebačkoj Dubravi, a petoricu policija sumnjiči za pokušaj ubojstva.\r\n\r\nIstraga je pokrenuta nakon što je zagrebačka policija u srijedu zaprimila snimku napada. Na snimci se vidi kako skupina mlađih osoba ispred odgojno-obrazovne ustanove u Ulici svetog Leopolda Mandića fizički napada mladića.', 'Kako neslužbeno doznaje Index, osumnjičeni maloljetnici imaju između 14 i 16 godina. Najstariji ima 16 godina, a ostali su mlađi.\r\n\r\nPolicija je u manje od 24 sata identificirala i uhitila sve osumnjičene. Kriminalističkim istraživanjem utvrđena je sumnja da se napad dogodio 8. lipnja u večernjim satima nakon verbalnog sukoba. Prema navodima policije, osumnjičeni su djelovali s namjerom da usmrte zasad nepoznatog mladića.\r\n\r\nNapad je, kako navode istražitelji, započeo jedan od maloljetnika koji je žrtvu više puta udario rukama u glavu i tijelo. Mladić je od udaraca pao na tlo, no napad se nastavio. Potom su mu se pridružila još četvorica maloljetnika koji su ga, prema sumnjama policije, više puta udarali nogama u glavu i tijelo te nastavili s napadom sve dok nije izgubio svijest.\r\n\r\nNakon što je petorica prestala s napadom, šesti maloljetnik navodno je još nekoliko puta nogom udario onesviještenog mladića u glavu i tijelo. Policija navodi da je cijelom događaju prisustvovao i sedmi maloljetnik koji nije sudjelovao u fizičkom napadu, ali je promatrao događaj te ostale verbalno bodrio i poticao.\r\n\r\nNakon dovršenog kriminalističkog istraživanja svi su predani pritvorskom nadzorniku. Petoricu maloljetnika policija sumnjiči za pokušaj ubojstva, šestog za sudjelovanje u tučnjavi, a sedmog za nasilničko ponašanje. \r\n\r\nNeslužbeno doznajemo da su tijekom ispitivanja tvrdili da ih je pijani muškarac maltretirao na igralištu škole. Ispričali su da je neke od njih dohvatio i podigao u zrak, ali kada ga je prvi oborio na tlo, svi su ga počeli udarati.\r\n\r\nNakon postupka na Županijskom sudu u Zagrebu svi su pušteni na slobodu uz mjere opreza. Određena im je obveza redovitog javljanja policiji te privremena mjera nadzora Hrvatskog zavoda za socijalni rad.', '79492919-199e-4bec-bda2-7d28ca066864.webp', 'kriminal', 0),
(27, '21.06.2026.', 'Ovoga smo se svi pribojavali: Odgađa se utakmica u Philadelphiji', 'Prema američkim zakonima prvi grom u radijusu od 13 kilometara automatski će prekinuti utakmicu.', 'Nakon deset čistih dana i 36 utakmica ovogodišnjeg Svjetskog prvenstva, a očekuje se i da će 11. dan s grupama G i H biti čist, 12. dana prijeti nam ono čega smo se najviše pribojavali, odgoda neke od utakmica.\r\n\r\nNaime, sutra u 23 sata po hrvatskom vremenu u Philadelphiji se u sklopu skupine I susreću Francuska i Irak. Ili bi se u to vrijeme trebali susresti.\r\n\r\nProblem nastaje u činjenici da se tijekom utakmice očekuje nevrijeme u radijusu od 13 kilometara od stadiona u Philadelphiji, a prema strogim američkim zakonima prvi grom unutar tog radijusa automatski će na najmanje pola sata prekinuti utakmicu.\r\n\r\nProšle godine ovako nešto igrači su proživljavali na Svjetskom klupskom prvenstvu koje se također održalo u SAD-u i u kojima je čak šest od ukupno 63 utakmice bilo odgađano ili prekinuto.', '63327272-svjetsko-nogometno-prvenstvo.jpg', 'sport', 0),
(29, '21.06.2026.', 'Čudesni Yamal uspio ono što je prije njega napravila samo jedna ', 'Čudesni Lamine Yamal u društvu Pelea.', 'Lamine Yamal nastavlja pomicati granice i rušiti rekorde koji su donedavno djelovali nedostižno.\r\n\r\nČudesni 18-godišnji Španjolac upisao se u povijest Svjetskih prvenstava nakon što je zabio prvi pogodak na utakmici svoje reprezentacije te postao tek drugi nogometaš star 18 godina ili mlađi kojem je to uspjelo na Mundijalima.\r\n\r\nPrije Yamala taj je podvig ostvario samo jedan igrač – legendarni Pele.\r\n\r\nBrazilska ikona imala je svega 17 godina kada je 1958. godine protiv Walesa postigla pogodak na Svjetskom prvenstvu i najavila jednu od najvećih karijera u povijesti nogometa.\r\n\r\nGotovo sedam desetljeća kasnije Yamal je ušao u isto društvo i još jednom potvrdio da ga mnogi smatraju najvećim talentom svoje generacije.', '63341081-lamine-yamal.webp', 'sport', 0),
(30, '21.06.2026.', 'Hrvat na meti kritika nakon poraza na SP-u: ', 'Među najglasnijim kritičarima bio je legendarni australski vratar Mark Bosnich, koji smatra da je utakmica za Australce krenula u pogrešnom smjeru još prije početnog zvižduka.', 'Australski izbornik Tony Popović našao se na udaru domaće javnosti nakon poraza svoje reprezentacije od Sjedinjenih Američkih Država (2:0) u drugom kolu Svjetskog prvenstva.\r\n\r\nNakon što je Australija u prvom nastupu šokirala Tursku i upisala jednu od najvećih pobjeda u svojoj novijoj povijesti, mnoge je iznenadila Popovićeva odluka da protiv Amerikanaca od prve minute ne zaigraju Nestory Irankunda i Connor Metcalfe, igrači koji su bili strijelci u tom velikom slavlju.\r\n\r\nMeđu najglasnijim kritičarima bio je legendarni australski vratar Mark Bosnich, koji smatra da je utakmica za Australce krenula u pogrešnom smjeru još prije početnog zvižduka.\r\n\r\n\"Vrlo je rijetko vidjeti da nakon jedne od najvećih pobjeda reprezentacije oba strijelca ostanu na klupi u sljedećoj utakmici. Takve stvari se gotovo nikad ne događaju\", poručio je Bosnich u analizi susreta.\r\n\r\nPrema njegovu mišljenju, promjene u sastavu negativno su utjecale na samopouzdanje momčadi i poremetile ritam koji je Australija stvorila protiv Turske.', '63335577-tony-popovic.webp', 'sport', 0),
(37, '21.06.2026.', 'Lorem Ipsum', 'Lorem Ipsum', 'Lorem Ipsum', '739a7533eb5dd79b87a73c9da01dd853.jpg', 'kriminal', 1),
(39, '21.06.2026.', 'Delete', 'Delete me', 'Please delete me', 'Sons of Liberty-WIP3.png', 'kriminal', 1),
(51, '21.06.2026.', '', '', '', '', '', 0);

-- --------------------------------------------------------

--
-- Table structure for table `korisnik`
--

CREATE TABLE `korisnik` (
  `id` int(11) NOT NULL,
  `name` varchar(32) CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `surname` varchar(64) CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `username` varchar(64) CHARACTER SET utf8 COLLATE utf8_croatian_ci NOT NULL,
  `password` varchar(255) NOT NULL,
  `level` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `korisnik`
--

INSERT INTO `korisnik` (`id`, `name`, `surname`, `username`, `password`, `level`) VALUES
(4, 'Ivan', 'Marjanić', 'imarjanic', '$2y$10$qcZa9IPZZD0jfiUc2Detu.luU3ZrIXRPX0WmDEYzoVa5EQQ10aP2y', 1),
(8, 'Ivan', 'Marjanić', 'ivanm', '$2y$10$iR9NSxqHtURb1.zGeY3BQOaPcJ/ZqUDcbUTaKKAgxjyT55DXTH/xy', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `articles`
--
ALTER TABLE `articles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `korisnik`
--
ALTER TABLE `korisnik`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `articles`
--
ALTER TABLE `articles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `korisnik`
--
ALTER TABLE `korisnik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
