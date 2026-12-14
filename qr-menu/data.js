(function(){
var KEY='qm_state_v1';
var CATS=[{id:'hot',ru:'Горячее',kz:'Ыстық тағамдар',en:'Mains'},{id:'st',ru:'Закуски',kz:'Тағамдар',en:'Starters'},{id:'sal',ru:'Салаты',kz:'Салаттар',en:'Salads'},{id:'dr',ru:'Напитки',kz:'Сусындар',en:'Drinks'},{id:'bar',ru:'Бар',kz:'Бар',en:'Bar'}];
var ITEMS=[
{id:'g1',c:'hot',i:'🥩',p:18500,tg:['hit'],ru:['Стейк рибай','300 г, мраморная говядина, соус демиглас'],kz:['Рибай стейкі','300 г, мәрмәр сиыр еті, демиглас тұздығы'],en:['Ribeye steak','300 g marbled beef, demi-glace']},
{id:'g2',c:'hot',i:'🍚',p:5200,tg:['hit'],ru:['Плов с бараниной','Рассыпчатый рис, нут, чеснок'],kz:['Қой етінен палау','Борпылдақ күріш, ноқат, сарымсақ'],en:['Lamb plov','Fluffy rice, chickpeas, garlic']},
{id:'g3',c:'hot',i:'🍜',p:3900,tg:['hot'],ru:['Лагман','Домашняя лапша, говядина, овощи'],kz:['Лағман','Үй кеспесі, сиыр еті, көкөністер'],en:['Laghman','Hand-pulled noodles, beef, vegetables']},
{id:'g4',c:'hot',i:'🍆',p:4200,tg:['veg'],ru:['Овощи на мангале','Баклажан, перец, цукини'],kz:['Мангалдағы көкөністер','Баклажан, бұрыш, кабачок'],en:['Grilled vegetables','Eggplant, pepper, zucchini']},
{id:'g5',c:'hot',i:'🍲',p:4800,tg:[],stop:1,ru:['Том ям','Кокосовое молоко, креветки, лайм'],kz:['Том ям','Кокос сүті, асшаяндар, лайм'],en:['Tom yum','Coconut milk, shrimp, lime']},
{id:'s1',c:'st',i:'🥟',p:1800,tg:[],ru:['Самса с говядиной','Слоёное тесто, говядина, лук'],kz:['Сиыр етті самса','Қатпарлы қамыр, сиыр еті, пияз'],en:['Beef samsa','Flaky pastry, beef, onion']},
{id:'s2',c:'st',i:'🫓',p:2900,tg:['veg'],ru:['Хумус с лепёшкой','Нут, тахини, оливковое масло'],kz:['Нан қосылған хумус','Ноқат, тахини, зәйтүн майы'],en:['Hummus with flatbread','Chickpeas, tahini, olive oil']},
{id:'a1',c:'sal',i:'🥗',p:3600,tg:['hit'],ru:['Цезарь с курицей','Романо, пармезан, соус цезарь'],kz:['Тауық етті Цезарь','Романо, пармезан, цезарь тұздығы'],en:['Chicken Caesar','Romaine, parmesan, Caesar dressing']},
{id:'a2',c:'sal',i:'🥒',p:3200,tg:['veg'],ru:['Греческий','Томаты, огурцы, маслины, фета'],kz:['Грек салаты','Қызанақ, қияр, зәйтүн, фета'],en:['Greek salad','Tomatoes, cucumber, olives, feta']},
{id:'d1',c:'dr',i:'🥭',p:2400,tg:[],ru:['Лимонад манго-маракуйя','0,5 л, свежие фрукты, мята'],kz:['Манго-маракуйя лимонады','0,5 л, жаңа піскен жемістер, жалбыз'],en:['Mango-passion lemonade','0.5 l, fresh fruit, mint']},
{id:'d2',c:'dr',i:'🍵',p:1200,tg:[],ru:['Чай с чабрецом','Чайник 0,6 л'],kz:['Жусан шәйі','Шайнек 0,6 л'],en:['Thyme tea','Pot 0.6 l']},
{id:'b1',c:'bar',i:'🍹',p:3500,tg:['18'],ru:['Мохито','Ром, лайм, мята, содовая'],kz:['Мохито','Ром, лайм, жалбыз, сода'],en:['Mojito','Rum, lime, mint, soda']},
{id:'b2',c:'bar',i:'🍊',p:3900,tg:['18'],ru:['Апероль шприц','Апероль, просекко, апельсин'],kz:['Апероль шприц','Апероль, просекко, апельсин'],en:['Aperol spritz','Aperol, prosecco, orange']}];
function load(){try{return JSON.parse(localStorage.getItem(KEY))||{}}catch(e){return {}}}
function save(s){try{localStorage.setItem(KEY,JSON.stringify(s));return true}catch(e){return false}}
window.QM={cats:CATS,base:ITEMS,save:save,
 state:function(){var s=load();s.ov=s.ov||{};s.extra=s.extra||[];s.calls=s.calls||[];s.orders=s.orders||[];s.reviews=s.reviews||[];s.pays=s.pays||[];
  if(!s.seeded){s.seeded=1;s.reviews=[{n:'Асель',r:5,t:'Очень вкусный плов, быстро принесли. Меню по QR удобное!',d:Date.now()-86400000*2},{n:'Данияр',r:4,t:'Хорошее место, на казахском тоже есть меню.',d:Date.now()-86400000},{n:'Гость',r:5,t:'Офицант пришёл через минуту после вызова 👍',d:Date.now()-3600000*5}];save(s)}
  return s},
 items:function(){var s=this.state();return ITEMS.concat(s.extra).map(function(x){var o=s.ov[x.id]||{},y=Object.assign({},x);if(o.p!=null)y.p=o.p;if(o.stop!=null)y.stop=o.stop;if(o.hide)y.hide=1;return y})},
 push:function(k,v){var s=this.state();s[k].unshift(v);save(s)},
 reset:function(){try{localStorage.removeItem(KEY)}catch(e){}}
};
})();
