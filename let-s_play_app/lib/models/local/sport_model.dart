class SportFieldModel {
  SportFieldModel({
    required this.id,
    required this.title,
    required this.city,
    required this.distance,
    required this.image,
    required this.grassType,
    required this.nbAvailableCourt,
    required this.womenOnly,
    required this.price,
    required this.liked,
  });
  late final int id;
  late final String title;
  late final String city;
  late final int distance;
  late final String image;
  late final String grassType;
  late final int nbAvailableCourt;
  late final bool womenOnly;
  late final String price;
  late final bool liked;

  SportFieldModel.fromJson(Map<String, dynamic> json){
    id = json['id'];
    title = json['title'];
    city = json['city'];
    distance = json['distance'];
    image = json['image'];
    grassType = json['grass_type'];
    nbAvailableCourt = json['nb_available_court'];
    womenOnly = json['women_only'];
    price = json['price'];
    liked = json['liked'];
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['id'] = id;
    data['title'] = title;
    data['city'] = city;
    data['distance'] = distance;
    data['image'] = image;
    data['grass_type'] = grassType;
    data['nb_available_court'] = nbAvailableCourt;
    data['women_only'] = womenOnly;
    data['price'] = price;
    data['liked'] = liked;
    return data;
  }

}