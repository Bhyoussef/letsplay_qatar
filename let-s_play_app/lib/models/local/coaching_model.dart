class CoachingModel {
  CoachingModel({
    required this.id,
    required this.name,
    required this.date,
    required this.photo,
    required this.price,
    required this.address,
  });
  late final int id;
  late final String name;
  late final String date;
  late final String photo;
  late final double price;
  late final String address;

  CoachingModel.fromJson(Map<String, dynamic> json){
    id = json['id'];
    name = json['name'];
    date = json['date'];
    price = json['price'];
    photo = json['photo'];
    address = json['address'];
  }

  Map<String, dynamic> toJson() {
    final data = <String, dynamic>{};
    data['id'] = id;
    data['name'] = name;
    data['date'] = date;
    data['price'] = price;
    data['photo'] = photo;
    data['address'] = address;
    return data;
  }
}