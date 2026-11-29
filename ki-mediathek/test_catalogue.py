from datetime import datetime
from unittest import TestCase, main
from unittest.mock import patch
from collect import BERLIN, canonical, collect, relevant, station

class CatalogueTests(TestCase):
    def test_relevance(self):
        self.assertFalse(relevant('Kiel und seine Kinder','Blick auf ein Kino'))
        self.assertTrue(relevant('ChatGPT im Unterricht',''))
        self.assertTrue(relevant('Robotik im Labor','Forschende testen lernende Greifarme'))
        self.assertFalse(relevant('Robotik AG','Eine Zeichentrickserie'))
    @patch('collect.time.sleep')
    @patch('collect.tv_day', return_value=[])
    @patch('collect.link_check', return_value='ok')
    @patch('collect.mv')
    def test_active_catalogue_migrates_older_entries(self, mv, *_):
        now = datetime(2026, 11, 29, tzinfo=BERLIN)
        items = [
            {'url': f'https://www.zdf.de/video/{n}', 'date': n + 1,
             'title': f'KI im Alltag {n}', 'sender': 'ZDF'}
            for n in range(270)
        ]
        mv.side_effect = lambda *_: [{**items[-1], '_desc': 'KI im Alltag'}]
        old = {'items': items[-160:], 'archived': items[:-160]}
        result, _ = collect(old, now)
        self.assertEqual([i['url'] for i in result['items']],
                         [i['url'] for i in reversed(items[-250:])])
        self.assertNotIn('archived', result)

    def test_source(self):
        self.assertEqual(canonical('https://www.ardmediathek.de.evil.invalid/x'),'')
        self.assertEqual(canonical('https://www.zdf.de/'),'')
        self.assertEqual(station('rbtv'),'Radio Bremen')
    @patch('collect.time.sleep')
    @patch('collect.mv',side_effect=OSError)
    def test_outage(self,*unused):
        old={'items':[{'url':'https://www.arte.tv/de/videos/test','date':1,'title':'Stand','sender':'ARTE'}]}
        with self.assertRaises(RuntimeError):collect(old,datetime.now(BERLIN))
        self.assertEqual(old['items'][0]['title'],'Stand')
if __name__=='__main__':main()
