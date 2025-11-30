-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Tempo de geração: 23/07/2025 às 11:47
-- Versão do servidor: 5.7.23-23
-- Versão do PHP: 8.1.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Banco de dados: `marc6070_123`
--

-- --------------------------------------------------------

--
-- Estrutura para tabela `administradores`
--

CREATE TABLE `administradores` (
  `id` int(11) NOT NULL,
  `nome_completo` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `senha` varchar(100) DEFAULT NULL,
  `cpf` varchar(20) DEFAULT NULL,
  `telefone` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `administradores`
--

INSERT INTO `administradores` (`id`, `nome_completo`, `email`, `senha`, `cpf`, `telefone`) VALUES
(1, '', 'pedroweiner.ans@gmail.com', '123', '111.111.111-11', '24981325219'),
(2, 'Pedro 2', 'pedroweiner.ans1@gmail.com', '123', '115.074.727-73', '24981325219'),
(3, 'Pedro 2', 'pedroweiner.ans1@gmail.com', '123', '115.074.727-73', '24981325219');

-- --------------------------------------------------------

--
-- Estrutura para tabela `contatos_imoveis`
--

CREATE TABLE `contatos_imoveis` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `telefone` varchar(15) NOT NULL,
  `imovel_interesse` varchar(50) NOT NULL,
  `mensagem` text NOT NULL,
  `data_contato` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `contatos_imoveis`
--

INSERT INTO `contatos_imoveis` (`id`, `nome`, `email`, `telefone`, `imovel_interesse`, `mensagem`, `data_contato`) VALUES
(1, 'pedro weiner barroso soares', 'pedroweiner.ans@gmail.com', '24993058619', 'Fazenda', 'Olá', '2025-04-17 04:13:38'),
(2, 'pedro weiner barroso soares', 'pedroweiner.ans@gmail.com', '24993058619', 'Depósito', '12233', '2025-04-17 04:23:55'),
(3, 'missed one dose of augmentin', 'ItetaHams@mailsphere.xyz', '85271746613', 'Haras', 'Ahn SG, Kim SJ, Kim C, Jeong J <a href=https://augmentin.top/>what\'s augmentin used for</a>', '2025-04-26 00:10:38'),
(4, 'Kathryn', 'deeter.kathryn@googlemail.com', '6802862321', '', 'Flash Deals + Extra $10 OFF First Order - Free Shipping -> Shop Now: https://mutualaffiliate.com/VaRSHO\r\n\r\nLimited Time: Tech, Fashion, Home Goods at Rock-Bottom Prices!\r\n\r\nP.S. As an affiliate, I may earn a small commission from purchases made through this e-store with my link above, at no additional cost to you.', '2025-04-26 08:21:38'),
(5, 'Ezra', 'ezra.mahaffey@googlemail.com', '883965478', 'Depósito', 'Hey,  \r\n\r\nThis is Mike Mahaffey from Monkey Digital,  \r\nI am getting in touch to discuss a exciting opportunity.  \r\n\r\nHow would you like to feature our banners on your platform and link back via your personalized tracking link towards popular products from our website?  \r\n\r\nThis way, you earn a solid 35% profit share, continuously from any sales that are made from your website.  \r\n\r\nThink about it, most website owners benefit from SEO, so this is a massive opportunity.  \r\n\r\nWe already have over 12,000 affiliates and our payouts are processed monthly.  \r\nRecently, we distributed a significant amount in payouts to our promoters.  \r\n\r\nIf this sounds good, kindly chat with us here:  \r\nhttps://monkeydigital.co/affiliates-whatsapp/  \r\n\r\nOr sign up today:  \r\nhttps://www.monkeydigital.co/join-our-affiliate-program/  \r\n\r\nCheers,  \r\nMike Mahaffey  \r\nMonkey Digital\r\nPhone/whatsapp: +1 (775) 314-7914', '2025-04-29 15:07:21'),
(6, 'Wesley', 'barraza.andrea@gmail.com', '424355693', 'Residência em Condomínio', 'Great Minds Think Differently (Free Newsletter)\r\n\r\n-> newsletter.scottdclary.com\r\n\r\nEach week, Scott\'s Newsletter breaks down the ideas, strategies, mental models and frameworks that separates the exceptional from the average.\r\n\r\nJoin 320,000+ entrepreneurs and innovators who use these insights to spot hidden opportunities and make smarter moves.\r\n\r\nIf you want to level up in your career. If you want to level up in your business. This is a free newsletter that will transform how you think, decide, and compete in today\'s complex world.\r\n\r\nSubscribe now. \r\n\r\nYour future self will thank you.\r\n\r\n-> newsletter.scottdclary.com', '2025-05-06 09:14:28'),
(7, 'Matt', 'mattbacak2025@gmail.com', '5905421630', 'Box de Mercado', 'Effortlessly create and manage a stunning, user-friendly local directory designed to bring value to your community and grow your business. Whether you’re a local marketer or agency owner, Local Directory Fortune empowers you to offer a valuable resource that showcases trusted businesses, builds relationships, and opens up opportunities for additional services.\r\n\r\n\r\nClick Here For More Info : https://warriorplus.com/o2/a/cn10g50/0', '2025-05-14 08:52:04'),
(8, 'Lon', 'coomes.lon@hotmail.com', '45567264', 'Quitinete', 'Hello,  \r\n\r\nI realize that many have difficulty understanding that SEO requires time and a well-planned monthly approach.  \r\n\r\nSadly, very few businesses have the patience to observe the gradual yet powerful gains that can elevate their company.  \r\n\r\nWith Google’s evolving algorithms, a consistent, long-term strategy is critical for getting a sustainable profit.  \r\n\r\nIf you agree this as the best strategy, give us a try!  \r\n\r\nDiscover Our Monthly SEO Services  \r\nhttps://www.digital-x-press.com/unbeatable-seo/  \r\n\r\nChat With Us on Live Support  \r\nhttps://www.digital-x-press.com/whatsapp-us/  \r\n\r\nWe provide exceptional value for your marketing budget, and you won’t regret choosing us as your SEO partner.  \r\n\r\nThank you,  \r\nDigital X SEO Experts  \r\nPhone/WhatsApp: +1 (844) 754-1148', '2025-05-15 15:52:41'),
(9, 'Leopoldo', 'serisier.leopoldo@gmail.com', '667747824', 'Fazenda', 'Hey,\r\n\r\nDiscovered KeySlim Drops yet? These miracle weight loss drops are transforming bodies overnight.\r\n\r\nGet KeySlim at 50% OFF today >> https://getkeyslimdrops.cc/vsl1/#aff=msk1981\r\n\r\nJust 10 drops daily. No dieting. Real results.\r\n\r\nTry risk-free now >> https://getkeyslimdrops.cc/vsl1/#aff=msk1981\r\n\r\nNext\r\n\r\nMy E-Commerce Affiliate E-Shops with Free Priority Shipping -> Shop Now:\r\nhttps://mutualaffiliate.com/VaRSHO\r\n\r\nP.S. As an affiliate, I may earn a small commission from purchases made with my links above, at no additional cost to you.', '2025-05-16 19:21:48'),
(10, 'Michaeldance', 'floodservice.bot@gmail.com', '88281971397', 'Sobrado', 'Hello Support! Hi, how are you?', '2025-05-20 12:54:59'),
(11, 'aurobindo finasteride reviews', 'Triatrict@mailport.lat', '89412635224', 'Chacara', '<a href=https://propecia2buy.top/>finpecia canada</a> fluvoxamine ciprofloxacin high creatinine But the plane was probably just avoiding turbulence, like other aircraft that crossed the Atlantic yesterday', '2025-05-22 02:46:27'),
(12, 'JosephPealp', 'josephvub@gmail.com', '81138955638', 'Lote Urbano', 'URGENT NOTIFICATION: \r\n \r\nOur industry analysis reveals that 97% of websites have CATASTROPHIC SEO errors. \r\n \r\nImagine: your target audience is searching for your services, but they\'re ONLY finding YOUR COMPETITORS. RIGHT NOW. \r\n \r\nEvery day of inaction means: \r\n \r\nBurning through your ad budget \r\nFlushing potential revenue down the drain \r\nStrengthening your competitors \r\n \r\nSTOP THE BLEEDING: Click here for a FREE audit + expert consultation: https://boostmysite.net/ \r\n \r\nYour website should be a SALES MACHINE, not a Black Hole for your money! \r\n \r\nThe time to act is NOW or NEVER. While you\'re reading this, your competitors have already fixed their errors and are snapping up YOUR customers. \r\n \r\nThe Boostmysite.net Team', '2025-05-28 21:04:47'),
(13, 'Jeff', 'pollak.jeff@googlemail.com', 'Aimvkqjeelcs', 'Imóvel Industrial', 'Lowest Retail Prices: Tech, Fashion & Home - Extra $20 OFF -> Shop Now:\r\nhttps://mutualaffiliate.com/VaRSHO\r\n\r\nFlash Deal: First 100 Orders Get VIP Status + Priority Shipping!\r\n\r\nView Hot Deals, unbelievable items for unbeatable prices on AliExpress Store - Free Priority Shipping -> Shop Now:\r\nhttps://mutualaffiliate.com/VaRSHO\r\n\r\nNext\r\n\r\n1 Tablet = Perfect Teeth? (Dental Industry Stunned)\r\n\r\nWarning: This isn\'t regular candy...\r\nIt\'s a probiotic breakthrough for your smile!\r\n\r\nSee why dentists love it: https://mutualaffiliate.com/X9UP5p\r\n\r\nP.S. As an affiliate, I may earn a small commission from purchases made with my links above, at no additional cost to you.', '2025-05-30 16:14:03'),
(14, 'augmentin what type of antibiotic', 'Triatrict@mailport.lat', '86878579391', 'Residencia em Condominio', '<a href=https://augmentin.top/>augmentin 625mg</a> A Complex Medical Case with a Complex Molecule', '2025-05-30 17:51:49'),
(15, 'Mailbanger', 'mailbangerusa@gmx.com', '274877145', 'Galpão', 'Skip the Ads – Get Instant Access to Millions of Verified Lead\r\n\r\nSupercharge Your Marketing with Mailbanger’s Opt-In Lists\r\nAffordable. Verified. Instant.\r\n\r\nSince 2012, Mailbanger.com has helped small businesses and startups grow with verified, opt-in marketing lists — without the high cost of pay-per-click ads.\r\n\r\n\r\nBenefits:\r\n-Own your leads for life\r\n\r\n\r\n-Updated regularly\r\n\r\n\r\n-Delivered in Excel format for easy sorting and targeting\r\n\r\nTop-Selling Data Packages:\r\n\r\n2025 USA Business Database Bundle\r\n\r\nContact millions of verified U.S. businesses.\r\n\r\nIncludes free LinkedIn and Executive Contact Database.\r\nhttps://www.mailbanger.com/usa-business-database-ultra-bundle\r\n\r\n\r\n2025 USA Residential Homeowners List\r\nNearly 200 million homeowner records across the U.S.\r\nhttps://www.mailbanger.com/usa-homeowners-database\r\n\r\n2024 100 Million USA Consumers List\r\n\r\nTarget by age, phone, address, and email.\r\n\r\nhttps://www.mailbanger.com/100-million-usa-consumers-mega-edition\r\n\r\n2025 SMS Marketing Package\r\n\r\nReach over 38 million U.S. customers via SMS.\r\nhttps://www.mailbanger.com/usa-mobile-cell-phone-leads\r\n\r\nUSA Charity Donor Leads\r\n\r\nConnect with verified charitable donors.\r\n\r\nhttps://www.mailbanger.com/usa-charity-donor-leads\r\n\r\n\r\n\r\nAustralia Consumer & Residential Leads\r\n\r\nTop-quality Australian marketing data.\r\n\r\nhttps://www.mailbanger.com/mailing-lists-australia\r\n\r\n850,000 Weight Loss Buyers – Updated Weekly\r\n\r\nEngaged, health-conscious buyers.\r\n\r\nhttps://www.mailbanger.com/weight-loss-diet-leads-lists\r\n\r\nEarn More with Mailbanger:\r\n\r\nJoin our affiliate program and earn 20% on every sale\r\nAverage sale value is $225+.\r\n\r\nhttps://www.mailbanger.com/affiliate-center\r\n\r\nStop overpaying for ads. Start owning your data.\r\nVisit https://www.mailbanger.com to get started today.', '2025-06-08 14:31:28'),
(16, 'Jorge', 'cornett.wilbur@msn.com', '08078776187', 'Chácara', 'Step into style with winter-ready picks\r\n\r\nWhether you\'re planning your cold-season wardrobe or just want a seasonal refresh, Native Passion is your go-to stop with timeless Classic Denim Jackets and warm, cozy sherpa styles — both perfect for staying warm and stylish.\r\n\r\n-- Shop Classic Denim Jackets: https://nativepassion.shop/classic-denim-jackets/\r\n=> Shop Sherpa Denim Jackets: https://nativepassion.shop/sherpa-denim-jackets/\r\n\r\nAct now and get your perfect jacket before they sell out.\r\n\r\n\r\nWhenever you choose to opt-out of subsequent correspondence from us, kindly fill the form at bit. ly/fillunsubform with your domain address (URL).\r\nLietzenburger Stra?E 90, Fort Covington, CA, USA, 91267', '2025-06-13 20:50:12'),
(17, 'Mailbanger', 'mailbangerusa@gmx.com', '951273015', 'Área Rural', 'Skip the Ads – Get Instant Access to Millions of Verified Lead\r\n\r\nSupercharge Your Marketing with Mailbanger’s Opt-In Lists\r\nAffordable. Verified. Instant.\r\n\r\nSince 2012, Mailbanger.com has helped small businesses and startups grow with verified, opt-in marketing lists — without the high cost of pay-per-click ads.\r\n\r\n\r\nBenefits:\r\n-Own your leads for life\r\n\r\n\r\n-Updated regularly\r\n\r\n\r\n-Delivered in Excel format for easy sorting and targeting\r\n\r\nTop-Selling Data Packages:\r\n\r\n2025 USA Business Database Bundle\r\n\r\nContact millions of verified U.S. businesses.\r\n\r\nIncludes free LinkedIn and Executive Contact Database.\r\nhttps://www.mailbanger.com/usa-business-database-ultra-bundle\r\n\r\n\r\n2025 USA Residential Homeowners List\r\nNearly 200 million homeowner records across the U.S.\r\nhttps://www.mailbanger.com/usa-homeowners-database\r\n\r\n2024 100 Million USA Consumers List\r\n\r\nTarget by age, phone, address, and email.\r\n\r\nhttps://www.mailbanger.com/100-million-usa-consumers-mega-edition\r\n\r\n2025 SMS Marketing Package\r\n\r\nReach over 38 million U.S. customers via SMS.\r\nhttps://www.mailbanger.com/usa-mobile-cell-phone-leads\r\n\r\nUSA Charity Donor Leads\r\n\r\nConnect with verified charitable donors.\r\n\r\nhttps://www.mailbanger.com/usa-charity-donor-leads\r\n\r\n\r\n\r\nAustralia Consumer & Residential Leads\r\n\r\nTop-quality Australian marketing data.\r\n\r\nhttps://www.mailbanger.com/mailing-lists-australia\r\n\r\n850,000 Weight Loss Buyers – Updated Weekly\r\n\r\nEngaged, health-conscious buyers.\r\n\r\nhttps://www.mailbanger.com/weight-loss-diet-leads-lists\r\n\r\nEarn More with Mailbanger:\r\n\r\nJoin our affiliate program and earn 20% on every sale\r\nAverage sale value is $225+.\r\n\r\nhttps://www.mailbanger.com/affiliate-center\r\n\r\nStop overpaying for ads. Start owning your data.\r\nVisit https://www.mailbanger.com to get started today.', '2025-06-14 19:07:00'),
(18, 'Raymondamago', 'raymondpaitor@gmail.com', '81546171829', 'Lote Comercial', 'Hey! otonielimoveis.com.br \r\n \r\nIt is possible to send commercial messages securely and in accordance with legal standards, without worrying about spam filters. \r\nThis ensures full compliance with data protection regulations, ensuring legitimate and transparent outreach. \r\nBecause Contact Forms are designed for legitimate messages, emails sent this way are less likely to be marked as spam. \r\nWe offer you to try our service for free. \r\nTrust us to deliver up to 50,000 messages reliably. \r\n \r\nThe cost of sending one million messages is $59. \r\n \r\nThis offer is automatically generated. \r\n \r\nContact us. \r\nTelegram - https://t.me/FeedbackFormEU \r\nWhatsApp - +375259112693 \r\nWhatsApp  https://wa.me/+375259112693 \r\nWe only use chat for communication.', '2025-06-17 15:12:34'),
(19, 'Raymondamago', 'raymondpaitor@gmail.com', '88349448731', 'Loja', 'Hola! otonielimoveis.com.br \r\n \r\nAre you aware that it is possible to legally and efficiently send commercial offers without intermediaries through website contact forms? \r\nWhen these messages are submitted, we do not use personal information, and messages are sent to official inquiry forms intended for business communication. \r\nAs Contact Forms prioritize real messages, submissions made through them are more likely to be seen by recipients. \r\nYou have the opportunity test our service at no cost. \r\nTrust us to deliver up to 50,000 messages reliably. \r\n \r\nThe cost of sending one million messages is $59. \r\n \r\nThis offer is automatically generated. \r\n \r\nContact us. \r\nTelegram - https://t.me/FeedbackFormEU \r\nWhatsApp - +375259112693 \r\nWhatsApp  https://wa.me/+375259112693 \r\nWe only use chat for communication.', '2025-06-20 16:32:21'),
(20, 'Jewel', 'jewel.brass@yahoo.com', '635153999', 'Sítio', 'Greetings,  \r\n\r\nI know that many struggle accepting that organic ranking growth takes patience and a methodical monthly approach.  \r\n\r\nThe reality is, very few site owners have the patience to observe the progressive yet powerful results that can completely change their business.  \r\n\r\nWith frequent SEO changes, a reliable, ongoing optimization plan is critical for securing a high return on investment.  \r\n\r\nIf you see this as the most effective strategy, give us a try!  \r\n\r\nDiscover Our Monthly SEO Services  \r\nhttps://www.digital-x-press.com/unbeatable-seo/  \r\n\r\nChat With Us on WhatsApp  \r\nhttps://www.digital-x-press.com/whatsapp-us/  \r\n\r\nWe offer unbeatable results for your investment, and you won’t regret choosing us as your digital agency.  \r\n\r\nLooking forward,  \r\nDigital X SEO Experts  \r\nPhone/WhatsApp: +1 (844) 754-1148', '2025-06-23 09:13:50'),
(21, 'Saul', 'braden.latonya2@msn.com', '08959655800', 'Lote Urbano', 'Cutting-edge Targeted marketing in bulk at affordable rates.\r\n\r\n- Engage with companies on a large scale\r\n- Generate profits, inquiries, agreements\r\n- Get into the inbox of countless for only $22\r\n\r\nSkyrocket your enterprise immediately!\r\n\r\n++ Visit: https://bit.ly/formorbits now\r\n\r\nReach out to 100M contact forms now.\r\n\r\nForm Orbits\r\nhello@formorbits.com\r\n167-169 Great Portland Street, London, England, W1W 5PF, United Kingdom\r\n\r\n\r\nWhenever you wish to stop getting subsequent emails from me, just follow the provided link: bit. ly/RemoveUs', '2025-06-24 00:05:52'),
(22, 'Mike Sander Wilson', 'info@professionalseocleanup.com', '85226194827', 'Deposito', 'Hi, \r\nWhile reviewing otonielimoveis.com.br, we spotted toxic backlinks that could put your site at risk of a Google penalty. \r\n \r\nWe can clean up your link profile and protect your rankings — all for just $5. \r\n \r\nFix it now before Google does: \r\nhttps://www.professionalseocleanup.com/ \r\n \r\nNeed help or questions? Chat here: \r\nhttps://www.professionalseocleanup.com/whatsapp/ \r\n \r\nBest, \r\nMike Sander Wilson\r\n \r\n+1 (855) 221-7591 \r\ninfo@professionalseocleanup.com', '2025-06-29 02:37:06'),
(23, 'Jesse', 'jeannie.brower@hotmail.com', '08673991423', 'Loja', 'Need a refresh for your fall/winter looks? We\'ve got you.\r\n\r\nLooking to upgrade your fall and winter wardrobe? Native Passion has you covered with must-have Denim Jackets with Hoodies and a huge variety of season-ready sweatshirts — perfect for layering and staying stylish all season long.\r\n\r\n>> Shop Denim Jackets with Hoodie: https://nativepassion.shop/denim-jackets-with-hoodie/\r\n# Browse All Sweatshirts: https://nativepassion.shop/sweatshirts/\r\n\r\nSnag your favorites before they\'re gone!\r\n\r\n\r\n\r\nIf you wish to stop getting subsequent notifications from our side, please fill the form at bit. ly/fillunsubform with your domain address (URL).\r\nZeppelinstr 19, Fort Edward, CA, USA, 93569', '2025-07-01 22:51:19'),
(24, 'Mike Diego Leroy', 'info@digital-x-press.com', '83981648751', 'Box de Mercado', 'Hi, \r\nI recognize that most website owners struggle grasping that organic ranking growth is a long-term game and a well-planned regular commitment. \r\n \r\nThe reality is, very few businesses have the patience to wait for the progressive yet meaningful results that can completely transform their online presence. \r\n \r\nWith Google’s evolving algorithms, a stable, long-term strategy including Answer Engine Optimization (AEO) is critical for achieving a profitable outcome. \r\n \r\nIf you agree this as the right approach, collaborate with us! \r\n \r\nExplore Our Monthly SEO Services https://www.digital-x-press.com/unbeatable-seo/ \r\n \r\nReach Out on Instant Messaging https://www.digital-x-press.com/whatsapp-us/ \r\n \r\nWe offer exceptional performance for your investment, and you will value choosing us as your SEO partner. \r\n \r\nKind regards, \r\nDigital X SEO Experts \r\nPhone/WhatsApp: +1 (844) 754-1148', '2025-07-03 04:30:54'),
(25, 'Mike Alfie Andersen', 'info@strictlydigital.net', '83876833935', 'Chacara', 'Hello, \r\n \r\nHaving some bunch of links redirecting to otonielimoveis.com.br could have 0 value or harmful results for your business. \r\n \r\nIt really makes no difference the total backlinks you have, what matters is the amount of search terms those domains appear in search for. \r\n \r\nThat is the critical thing. \r\nNot the overrated Moz DA or Domain Rating. \r\nAnyone can manipulate those. \r\nBUT the number of ranking keywords the domains that send backlinks to you have. \r\nThat’s what really matters. \r\n \r\nGet these quality links point to your website and you will ROCK! \r\n \r\nWe are offering this exclusive SEO package here: \r\nhttps://www.strictlydigital.net/product/semrush-backlinks/ \r\n \r\nIn doubt, or want clarification, message us here: \r\nhttps://www.strictlydigital.net/whatsapp-us/ \r\n \r\nKind regards, \r\nMike Alfie Andersen\r\n \r\nstrictlydigital.net \r\nPhone/WhatsApp: +1 (877) 566-3738', '2025-07-07 15:32:56'),
(26, 'Mike Oskar Visser', 'mike@monkeydigital.co', '89874572831', 'Imovel para Temporada', 'Dear Webmaster, \r\n \r\nI wanted to reach out with something that could seriously help your website’s traffic. We work with a trusted ad network that allows us to deliver genuine, geo-targeted social ads traffic for just $10 per 10,000 visits. \r\n \r\nThis isn\'t bot traffic—it’s actual users, tailored to your target country and niche. \r\n \r\nWhat you get: \r\n \r\n10,000+ real visitors for just $10 \r\nLocalized traffic for multiple regions \r\nScalability available based on your needs \r\nTrusted by SEO experts—we even use this for our SEO clients! \r\n \r\nReady to scale? Check out the details here: \r\nhttps://www.monkeydigital.co/product/country-targeted-traffic/ \r\n \r\nOr connect instantly on WhatsApp: \r\nhttps://monkeydigital.co/whatsapp-us/ \r\n \r\nLet\'s get started today! \r\n \r\nBest, \r\nMike Oskar Visser\r\n \r\nPhone/whatsapp: +1 (775) 314-7914', '2025-07-10 17:30:12'),
(27, 'Charleszoods', 'xrumer@dollarspace.pw', '81213851976', 'Residencia em Condominio', 'Planning your next adventure? Let ItaliaRail be your trusted companion for seamless travel across Italy \r\nand beyond! \r\nWith our easy booking platform, you’ll find the best routes, competitive prices, \r\nand real-time updates—making your trip as smooth as the scenic landscapes outside your window. \r\n \r\nWhether you\'re exploring the romantic canals of Venice, the historic streets of Rome, \r\nor venturing further across Europe, we ensure comfort, reliability, and unforgettable experiences. \r\n \r\nWhy choose ItaliaRail? Enjoy exclusive benefits like flexible tickets, 24/7 customer support, \r\nand special discounts for frequent travelers. Skip the hassle and travel smarter—your dream getaway \r\nis just a click away. Book with ItaliaRail today and let the journey inspire you! \r\n \r\n<a href=https://dollarspace.pw/fsm>car 2 rent</a>', '2025-07-11 23:51:09'),
(28, 'NelsonCem', 'nelson.bob22@gmail.com', '86524945522', 'Depósito', 'Hello, \r\n \r\nReggae music download private server, https://0daymusic.org \r\nMP3/FLAC, label, music videos,Fans giving you full access to exclusive electronic, rap, rock, trance, dance... music. \r\n \r\n0day team.', '2025-07-13 03:05:31'),
(29, 'WayneFah', 'wayne001@gmail.com', '87957275254', 'Residência', 'Hello, \r\n \r\nClub music download FTP, quality music https://0daymusic.org \r\nMP3/FLAC, label, music videos, soft, nfo. Fans giving you full access to exclusive electronic, rap, rock, trance, dance... music. \r\n \r\n0day team.', '2025-07-13 04:43:00'),
(30, 'Nelsonphicy', 'nelson.bob22@gmail.com', '87438187823', 'Lote Urbano', 'Hello, \r\n \r\nReggae music download private server, https://0daymusic.org \r\nMP3/FLAC, label, music videos,Fans giving you full access to exclusive electronic, rap, rock, trance, dance... music. \r\n \r\n0day team.', '2025-07-13 17:50:45'),
(31, 'Mike Joan Bonnet', 'mike@monkeydigital.co', '81821275782', 'Terreno', 'Hello, \r\n \r\nThis is Mike from Monkey Digital, \r\nI am getting in touch about a great business deal. \r\n \r\nHow would you like to feature our ads on your website and link back via your custom tracking link towards popular SEO solutions from our business? \r\n \r\nThis way, you receive a recurring 35% commission, continuously from any transactions that come in from your site. \r\n \r\nThink about it, all businesses benefit from SEO, so this is a huge opportunity. \r\n \r\nWe already have thousands of affiliates and our payouts are processed every month. \r\nRecently, we reached a significant amount in commissions to our partners. \r\n \r\nIf you want in, kindly contact us here: \r\nhttps://monkeydigital.co/affiliates-whatsapp/ \r\n \r\nOr join us today: \r\nhttps://www.monkeydigital.co/join-our-affiliate-program/ \r\n \r\nBest Regards, \r\nMike Joan Bonnet\r\n \r\nPhone/whatsapp: +1 (775) 314-7914', '2025-07-15 00:20:33'),
(32, 'Dalene', 'hacked@otonielimoveis.com.br', '636822755', 'Imóvel para Temporada', 'We have hacked your website https://otonielimoveis.com.br and extracted your databases.\r\n\r\nHow did this happen?\r\n\r\nOur team has found a vulnerability within your site that we were able to exploit. After finding the vulnerability we were able to get your database credentials and extract your entire database and move the information to an offshore server.\r\n\r\nWhat does this mean?\r\n\r\nWe will systematically go through a series of steps of totally damaging your reputation. First your database will be leaked or sold to the highest bidder which they will use with whatever their intentions are. Next if there are e-mails found they will be e-mailed that their information has been sold or leaked and your site https://otonielimoveis.com.br was at fault thusly damaging your reputation and having angry customers/associates with whatever angry customers/associates do. Lastly any links that you have indexed in the search engines will be de-indexed based off of blackhat techniques that we used in the past to de-index Our targets.\r\n\r\nHow do i stop this?\r\n\r\nWe are willing to refrain from destroying your site\'s reputation for a small fee. The current fee is $5000 in bitcoins (0.043 BTC).\r\n\r\nSend the bitcoin to the following Bitcoin address (Make sure to copy and paste):\r\n\r\n bc1qv46zymwh23dnseht0442w5pyszkgwasqm7fqme \r\n\r\nOnce you have paid we will automatically get informed that it was your payment. Please note that you have to make payment within 5 days after receiving this e-mail or the database leak, e-mails dispatched, and de-index of your site WiLL start!\r\n\r\nHow do i get Bitcoins?\r\n\r\nYou can easily buy bitcoins via several websites or even offline from a Bitcoin-ATM.\r\n\r\nWhat if i don\'t pay?\r\n\r\nWe will start the attack at the indicated date and uphold it until you do, there\'s no counter measure to this, you will Only end up wasting more money trying to find a solution. We will completely destroy your reputation amongst google and your customers.\r\n\r\nThis is not a hoax, do not reply to this email, don\'t try to reason or negotiate, we will not read any replies. Once you have paid we will stop what we were doing and you will never hear from us again!\r\n\r\nPlease note that Bitcoin is anonymous and no one will find out that you have complied.', '2025-07-19 08:43:21'),
(33, 'Mike Tobias Wouters', 'info@speed-seo.net', '86873723166', 'Terreno', 'Hi, \r\nWorried about hidden SEO issues on your website? Let us help — completely free. \r\nRun a 100% free SEO check and discover the exact problems holding your site back from ranking higher on Google. \r\n \r\nRun Your Free SEO Check Now \r\nhttps://www.speed-seo.net/check-site-seo-score/ \r\n \r\nOr chat with us and our agent will run the report for you: https://www.speed-seo.net/whatsapp-with-us/ \r\n \r\nBest regards, \r\n \r\n \r\nMike Tobias Wouters\r\n \r\nSpeed SEO Digital \r\nEmail: info@speed-seo.net \r\nPhone/WhatsApp: +1 (833) 454-8622', '2025-07-19 12:03:36'),
(34, 'Houston', 'hacked@otonielimoveis.com.br', '5626770501', 'Galpão', 'We have hacked your website https://otonielimoveis.com.br and extracted your databases.\r\n\r\nHow did this happen?\r\n\r\nOur team has found a vulnerability within your site that we were able to exploit. After finding the vulnerability we were able to get your database credentials and extract your entire database and move the information to an offshore server.\r\n\r\nWhat does this mean?\r\n\r\nWe will systematically go through a series of steps of totally damaging your reputation. First your database will be leaked or sold to the highest bidder which they will use with whatever their intentions are. Next if there are e-mails found they will be e-mailed that their information has been sold or leaked and your site https://otonielimoveis.com.br was at fault thusly damaging your reputation and having angry customers/associates with whatever angry customers/associates do. Lastly any links that you have indexed in the search engines will be de-indexed based off of blackhat techniques that we used in the past to de-index Our targets.\r\n\r\nHow do i stop this?\r\n\r\nWe are willing to refrain from destroying your site\'s reputation for a small fee. The current fee is $4000 in bitcoins (0.034 BTC).\r\n\r\nSend the bitcoin to the following Bitcoin address (Make sure to copy and paste):\r\n\r\n bc1qsds43kee6tgrtnzt9rcyaxdvz3v6sya4sv43pt \r\n\r\nOnce you have paid we will automatically get informed that it was your payment. Please note that you have to make payment within 5 days after receiving this e-mail or the database leak, e-mails dispatched, and de-index of your site WiLL start!\r\n\r\nHow do i get Bitcoins?\r\n\r\nYou can easily buy bitcoins via several websites or even offline from a Bitcoin-ATM.\r\n\r\nWhat if i don\'t pay?\r\n\r\nWe will start the attack at the indicated date and uphold it until you do, there\'s no counter measure to this, you will Only end up wasting more money trying to find a solution. We will completely destroy your reputation amongst google and your customers.\r\n\r\nThis is not a hoax, do not reply to this email, don\'t try to reason or negotiate, we will not read any replies. Once you have paid we will stop what we were doing and you will never hear from us again!\r\n\r\nPlease note that Bitcoin is anonymous and no one will find out that you have complied.', '2025-07-21 12:10:32');

-- --------------------------------------------------------

--
-- Estrutura para tabela `corretores`
--

CREATE TABLE `corretores` (
  `id` int(11) NOT NULL,
  `nome` varchar(255) NOT NULL,
  `telefone` varchar(50) NOT NULL,
  `foto` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Estrutura para tabela `documentos_imoveis`
--

CREATE TABLE `documentos_imoveis` (
  `id` int(11) NOT NULL,
  `imovel_id` int(11) NOT NULL,
  `nome_arquivo` varchar(255) NOT NULL,
  `tipo_arquivo` varchar(100) DEFAULT NULL,
  `data_upload` datetime DEFAULT CURRENT_TIMESTAMP,
  `descricao` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `documentos_imoveis`
--

INSERT INTO `documentos_imoveis` (`id`, `imovel_id`, `nome_arquivo`, `tipo_arquivo`, `data_upload`, `descricao`) VALUES
(2, 18, '6802811569a24_Lote_B61I.pdf', 'application/pdf', '2025-04-18 13:43:01', 'Lote');

-- --------------------------------------------------------

--
-- Estrutura para tabela `imagens_imoveis`
--

CREATE TABLE `imagens_imoveis` (
  `id` int(11) NOT NULL,
  `imovel_id` int(11) DEFAULT NULL,
  `imagem` varchar(255) DEFAULT NULL,
  `tipo` varchar(50) DEFAULT NULL,
  `ordem` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `imagens_imoveis`
--

INSERT INTO `imagens_imoveis` (`id`, `imovel_id`, `imagem`, `tipo`, `ordem`) VALUES
(27, 18, '68026e1cefe90_Imagem do WhatsApp de 2025-04-18 à(s) 07.51.09_b7c77ef3.jpg', 'interna', 1),
(28, 18, '68026e1cf0896_Imagem do WhatsApp de 2025-04-18 à(s) 07.49.54_defde1f6.jpg', 'interna', 2);

-- --------------------------------------------------------

--
-- Estrutura para tabela `imoveis`
--

CREATE TABLE `imoveis` (
  `id` int(11) NOT NULL,
  `titulo` varchar(255) DEFAULT NULL,
  `endereco` varchar(255) DEFAULT NULL,
  `metragem` int(11) DEFAULT '0',
  `quartos` int(11) DEFAULT '0',
  `banheiros` int(11) DEFAULT '0',
  `vagas_garagem` int(11) DEFAULT '0',
  `preco` decimal(12,2) DEFAULT '0.00',
  `condominio` decimal(10,2) DEFAULT '0.00',
  `iptu` decimal(10,2) DEFAULT '0.00',
  `imagem` varchar(255) DEFAULT NULL,
  `destaque` tinyint(1) DEFAULT '0',
  `todas_fotos` text,
  `videos_imoveis` text,
  `foto_1` varchar(255) DEFAULT NULL,
  `foto_2` varchar(255) DEFAULT NULL,
  `foto_3` varchar(255) DEFAULT NULL,
  `foto_4` varchar(255) DEFAULT NULL,
  `foto_5` varchar(255) DEFAULT NULL,
  `foto_6` varchar(255) DEFAULT NULL,
  `foto_7` varchar(255) DEFAULT NULL,
  `foto_8` varchar(255) DEFAULT NULL,
  `foto_9` varchar(255) DEFAULT NULL,
  `foto_10` varchar(255) DEFAULT NULL,
  `video_1` varchar(255) DEFAULT NULL,
  `video_2` varchar(255) DEFAULT NULL,
  `video_3` varchar(255) DEFAULT NULL,
  `video_4` varchar(255) DEFAULT NULL,
  `video_5` varchar(255) DEFAULT NULL,
  `tipo_imovel` varchar(50) DEFAULT NULL,
  `finalidade` varchar(50) DEFAULT NULL,
  `descricao_completa` text,
  `descricao` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `imoveis`
--

INSERT INTO `imoveis` (`id`, `titulo`, `endereco`, `metragem`, `quartos`, `banheiros`, `vagas_garagem`, `preco`, `condominio`, `iptu`, `imagem`, `destaque`, `todas_fotos`, `videos_imoveis`, `foto_1`, `foto_2`, `foto_3`, `foto_4`, `foto_5`, `foto_6`, `foto_7`, `foto_8`, `foto_9`, `foto_10`, `video_1`, `video_2`, `video_3`, `video_4`, `video_5`, `tipo_imovel`, `finalidade`, `descricao_completa`, `descricao`) VALUES
(18, 'Encantador Sítio com Estrutura de Pousada em Javary', 'R. do Recreio, 128-210 - Vila Selma, Miguel Pereira - RJ, 26900-000, Brazil', 5000, 3, 3, 2, 2800000.00, 0.00, 0.00, '6802746838a63_Imagem do WhatsApp de 2025-04-18 à(s) 07.49.54_defde1f6.jpg', 0, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'sitio', 'venda', NULL, 'Encantador Sítio de 5.000m² no Javary – Um verdadeiro refúgio de conto de fadas!\r\n\r\nLocalizado em uma das regiões mais promissoras, ao lado do futuro Parque da Bíblia e a apenas 250 metros do lago, este magnífico sítio no Javary é um verdadeiro convite à tranquilidade, lazer e bem-estar. Com uma área total de 5.000m², a propriedade é ideal tanto para uso familiar quanto para investimentos como uma charmosa pousada.\r\n\r\nA casa principal, com arquitetura que remete aos filmes de contos de fadas, é puro encanto. Ela conta com 2 suítes, 1 quarto adicional, banheiro social, copa, cozinha, lavanderia, jardim de inverno, e espaços de convivência acolhedores como ambientes com lareira, salas de jantar e café e uma agradável sala de leitura. Tudo rodeado por um clima bucólico e sereno.\r\n\r\nA área externa é um verdadeiro complexo de lazer e funcionalidade, composta por:\r\n\r\nÁrea gourmet com quatro ambientes integrados – perfeita para confraternizações e momentos especiais;\r\n\r\nPiscina ampla, ideal para os dias ensolarados;\r\n\r\nSauna, proporcionando relaxamento total;\r\n\r\nCampinho de futebol society, para diversão e esporte ao ar livre;\r\n\r\nAteliê, um espaço criativo para artes e projetos pessoais;\r\n\r\n3 suítes externas prontas para uso, e 2 suítes adicionais que podem ser reformadas conforme seu estilo;\r\n\r\nLavanderia externa;\r\n\r\nCapela, um espaço espiritual e acolhedor;\r\n\r\nGaragem, com espaço para vários veículos.\r\n\r\nEssa propriedade é perfeita para quem busca qualidade de vida, natureza, e ainda sonha em empreender com charme e autenticidade. Seja para morar, descansar ou transformar em uma linda pousada, este sítio é simplesmente encantador.');

-- --------------------------------------------------------

--
-- Estrutura para tabela `links_temporarios`
--

CREATE TABLE `links_temporarios` (
  `id` int(11) NOT NULL,
  `id_imovel` int(11) NOT NULL,
  `token` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `validade` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `links_temporarios`
--

INSERT INTO `links_temporarios` (`id`, `id_imovel`, `token`, `validade`) VALUES
(1, 18, '37a6f20122b7c1046691047f09f2e480139fb21d9cd1d2885c2dd82545cf4b6c', '2025-04-21 10:56:41'),
(2, 18, '9fe392a11e76e64432758c792a9f3416850359915772dea1f8c105e03080eead', '2025-04-20 11:05:22');

-- --------------------------------------------------------

--
-- Estrutura para tabela `links_unicos`
--

CREATE TABLE `links_unicos` (
  `id` int(11) NOT NULL,
  `imovel_id` int(11) NOT NULL,
  `token` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `data_expiracao` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Despejando dados para a tabela `links_unicos`
--

INSERT INTO `links_unicos` (`id`, `imovel_id`, `token`, `data_expiracao`) VALUES
(18, 18, '4f93456160ee1ff30f8bbbda206ff27a', '2025-04-24 19:33:59');

-- --------------------------------------------------------

--
-- Estrutura para tabela `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nome` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `cpf` varchar(14) NOT NULL,
  `data_nascimento` date NOT NULL,
  `endereco` text NOT NULL,
  `telefone` varchar(20) NOT NULL,
  `senha` varchar(255) NOT NULL,
  `tipo` enum('admin','usuario') DEFAULT 'usuario',
  `aprovado` tinyint(1) DEFAULT '0',
  `criado_em` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `usuarios`
--

INSERT INTO `usuarios` (`id`, `nome`, `email`, `cpf`, `data_nascimento`, `endereco`, `telefone`, `senha`, `tipo`, `aprovado`, `criado_em`) VALUES
(1, 'Marcela Barroso Soares', 'marcela@gmail.com', '051.869.747-90', '1980-10-24', 'Rua Bernardo Sayão, 377, Governador Portela, Miguel Pereira, RJ', '24993058619', '$2y$10$nOcw29P9K2dOtY62gsj.TuczCOjQLAOSAexHzFns4KNp7kArdgwfi', 'usuario', 1, '2025-04-16 23:17:10'),
(2, 'pedro weiner barroso soares', 'pedroweiner.ans@gmail.com', '115.074.727-73', '1998-03-31', 'RUA BERNARDO SAYÃO, 377\r\nCASA', '24981325219', '$2y$10$g9iP4eK8zw2HuSli4Txvb.1.Hl1nXGcsQKFWdjete7ixLKUqg.w1i', 'admin', 1, '2025-04-16 23:20:14'),
(6, 'OTONIEL MOURA DE PAULO JUNIOR', 'otoniel@otonielimoveis.com.br', '006.052.817-69', '1970-04-22', 'TONIO LEO MOURAO 437\r\nBairro: CENTRO	PATY DO ALFERES/RJ	26950-000', '24 98143-0115', '$2y$10$tNi0EVjFZSjUFQw/DHUTeefpWYZcTdJs7VLRW8tciJuF1qMbHBGNC', 'admin', 1, '2025-04-18 18:32:48');

-- --------------------------------------------------------

--
-- Estrutura para tabela `videos_imoveis`
--

CREATE TABLE `videos_imoveis` (
  `id` int(11) NOT NULL,
  `id_imovel` int(11) DEFAULT NULL,
  `url_video` varchar(255) DEFAULT NULL,
  `descricao` varchar(255) DEFAULT NULL,
  `imovel_id` int(11) NOT NULL,
  `ordem` int(11) DEFAULT '0',
  `video` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Despejando dados para a tabela `videos_imoveis`
--

INSERT INTO `videos_imoveis` (`id`, `id_imovel`, `url_video`, `descricao`, `imovel_id`, `ordem`, `video`) VALUES
(43, NULL, 'uploads/imoveis/68026e1cf121a_video parque da biblia 2.mp4', NULL, 18, 1, '68026e1cf121a_video parque da biblia 2.mp4'),
(44, NULL, 'uploads/imoveis/68026e1cf2450_video parque da biblia 3.mp4', NULL, 18, 2, '68026e1cf2450_video parque da biblia 3.mp4'),
(45, NULL, 'uploads/imoveis/68026e1cf39c9_video parque da biblia 5.mp4', NULL, 18, 3, '68026e1cf39c9_video parque da biblia 5.mp4'),
(46, NULL, 'uploads/imoveis/68026e1d00025_video parque da biblia 6.mp4', NULL, 18, 4, '68026e1d00025_video parque da biblia 6.mp4'),
(47, NULL, 'uploads/imoveis/68026e1d009be_video parque da biblia 7.mp4', NULL, 18, 5, '68026e1d009be_video parque da biblia 7.mp4'),
(48, NULL, 'uploads/imoveis/68026e1d0128a_video parque da biblia 9.mp4', NULL, 18, 6, '68026e1d0128a_video parque da biblia 9.mp4'),
(49, NULL, NULL, NULL, 18, 1, '680501ecb1bc3_video.mp4');

--
-- Índices para tabelas despejadas
--

--
-- Índices de tabela `administradores`
--
ALTER TABLE `administradores`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `contatos_imoveis`
--
ALTER TABLE `contatos_imoveis`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `corretores`
--
ALTER TABLE `corretores`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `documentos_imoveis`
--
ALTER TABLE `documentos_imoveis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `imovel_id` (`imovel_id`);

--
-- Índices de tabela `imagens_imoveis`
--
ALTER TABLE `imagens_imoveis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_imagem_imovel` (`imovel_id`);

--
-- Índices de tabela `imoveis`
--
ALTER TABLE `imoveis`
  ADD PRIMARY KEY (`id`);

--
-- Índices de tabela `links_temporarios`
--
ALTER TABLE `links_temporarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `id_imovel` (`id_imovel`);

--
-- Índices de tabela `links_unicos`
--
ALTER TABLE `links_unicos`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`);

--
-- Índices de tabela `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `cpf` (`cpf`);

--
-- Índices de tabela `videos_imoveis`
--
ALTER TABLE `videos_imoveis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_imovel` (`id_imovel`),
  ADD KEY `imovel_id` (`imovel_id`);

--
-- AUTO_INCREMENT para tabelas despejadas
--

--
-- AUTO_INCREMENT de tabela `administradores`
--
ALTER TABLE `administradores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de tabela `contatos_imoveis`
--
ALTER TABLE `contatos_imoveis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT de tabela `corretores`
--
ALTER TABLE `corretores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de tabela `documentos_imoveis`
--
ALTER TABLE `documentos_imoveis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `imagens_imoveis`
--
ALTER TABLE `imagens_imoveis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT de tabela `imoveis`
--
ALTER TABLE `imoveis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `links_temporarios`
--
ALTER TABLE `links_temporarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de tabela `links_unicos`
--
ALTER TABLE `links_unicos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT de tabela `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de tabela `videos_imoveis`
--
ALTER TABLE `videos_imoveis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- Restrições para tabelas despejadas
--

--
-- Restrições para tabelas `documentos_imoveis`
--
ALTER TABLE `documentos_imoveis`
  ADD CONSTRAINT `documentos_imoveis_ibfk_1` FOREIGN KEY (`imovel_id`) REFERENCES `imoveis` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `imagens_imoveis`
--
ALTER TABLE `imagens_imoveis`
  ADD CONSTRAINT `fk_imagem_imovel` FOREIGN KEY (`imovel_id`) REFERENCES `imoveis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `imagens_imoveis_ibfk_1` FOREIGN KEY (`imovel_id`) REFERENCES `imoveis` (`id`) ON DELETE CASCADE;

--
-- Restrições para tabelas `links_temporarios`
--
ALTER TABLE `links_temporarios`
  ADD CONSTRAINT `links_temporarios_ibfk_1` FOREIGN KEY (`id_imovel`) REFERENCES `imoveis` (`id`);

--
-- Restrições para tabelas `videos_imoveis`
--
ALTER TABLE `videos_imoveis`
  ADD CONSTRAINT `fk_video_imovel` FOREIGN KEY (`imovel_id`) REFERENCES `imoveis` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `videos_imoveis_ibfk_1` FOREIGN KEY (`id_imovel`) REFERENCES `imoveis` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
